<?php

namespace App\Services\Sales;

use App\Models\Sales\RevenueTransaction;
use App\Models\Sales\SalesOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RevenueService
{
    /**
     * Record revenue when order status changes to 'running' or 'completed'
     * 
     * @param SalesOrder $order
     * @param string $newStatus
     * @param string $oldStatus
     * @return RevenueTransaction|null
     */
    public function recordRevenue(SalesOrder $order, string $newStatus, string $oldStatus): ?RevenueTransaction
    {
        // Only record revenue when transitioning to 'running' or 'completed'
        if (!in_array($newStatus, ['running', 'completed'])) {
            return null;
        }

        // Don't record if already in that status (no change)
        if ($oldStatus === $newStatus) {
            return null;
        }

        // Load relationships if not loaded
        if (!$order->relationLoaded('license')) {
            $order->load('license.licenseType');
        }

        $license = $order->license;
        if (!$license) {
            return null;
        }

        // Determine revenue type
        $licenseType = $license->licenseType;
        $revenueType = 'subscription';
        
        // Check if lifetime license (typically license_type_id = 1 or name contains 'lifetime')
        if ($licenseType && (
            $licenseType->id === 1 || 
            stripos($licenseType->name, 'lifetime') !== false ||
            stripos($licenseType->name, 'selamanya') !== false
        )) {
            $revenueType = 'lifetime';
            
            // For lifetime, only record once
            $existingTransaction = RevenueTransaction::where('sales_order_id', $order->id)
                ->where('revenue_type', 'lifetime')
                ->exists();
            
            if ($existingTransaction) {
                return null; // Already recorded
            }
        }

        // Calculate period dates
        $periodStart = null;
        $periodEnd = null;
        
        if ($newStatus === 'running' && $order->activated_at) {
            $periodStart = Carbon::parse($order->activated_at);
            
            // Calculate period end based on license type
            if ($licenseType) {
                switch ($licenseType->id) {
                    case 2: // Monthly
                        $periodEnd = $periodStart->copy()->addMonth();
                        break;
                    case 3: // Yearly
                        $periodEnd = $periodStart->copy()->addYear();
                        break;
                    default:
                        if ($license->trial_duration) {
                            $periodEnd = $periodStart->copy()->addDays((int) $license->trial_duration);
                        }
                }
            }
        }

        // Create revenue transaction
        return RevenueTransaction::create([
            'sales_order_id' => $order->id,
            'order_number' => $order->order_number,
            'product_license_id' => $order->product_license_id,
            'revenue_amount' => $order->total_amount,
            'revenue_type' => $revenueType,
            'transaction_date' => $newStatus === 'running' ? ($order->activated_at ?? now()) : ($order->completed_at ?? now()),
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
        ]);
    }

    /**
     * Get total revenue from transactions
     */
    public function getTotalRevenue(): float
    {
        return RevenueTransaction::sum('revenue_amount');
    }

    /**
     * Get revenue for a specific period
     */
    public function getRevenueByPeriod(Carbon $startDate, Carbon $endDate): float
    {
        return RevenueTransaction::whereBetween('transaction_date', [$startDate, $endDate])
            ->sum('revenue_amount');
    }

    /**
     * Get monthly revenue data for charts
     */
    public function getMonthlyRevenue(int $months = 12): array
    {
        return RevenueTransaction::select(
                DB::raw('MONTH(transaction_date) as month'),
                DB::raw('YEAR(transaction_date) as year'),
                DB::raw('SUM(revenue_amount) as revenue'),
                DB::raw('COUNT(*) as transactions')
            )
            ->where('transaction_date', '>=', now()->subMonths($months))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'period' => Carbon::create($item->year, $item->month)->format('M Y'),
                    'revenue' => $item->revenue,
                    'transactions' => $item->transactions,
                ];
            })
            ->toArray();
    }

    /**
     * Get daily revenue data
     */
    public function getDailyRevenue(int $days = 30): array
    {
        return RevenueTransaction::select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('SUM(revenue_amount) as revenue'),
                DB::raw('COUNT(*) as transactions')
            )
            ->where('transaction_date', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => Carbon::parse($item->date)->format('d M'),
                    'revenue' => $item->revenue,
                    'transactions' => $item->transactions,
                ];
            })
            ->toArray();
    }
}
