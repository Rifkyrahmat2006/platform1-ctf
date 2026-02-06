<?php

namespace App\Services\Product;

use App\Models\Sales\Product;
use App\Models\Sales\LicenseKey;
use App\Models\Sales\SalesOrder;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class ReportingService
{
    /**
     * Get product sales summary
     */
    public function getProductSalesSummary(
        ?Carbon $startDate = null,
        ?Carbon $endDate = null
    ): array {
        $query = SalesOrder::completed();

        if ($startDate) {
            $query->where('completed_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('completed_at', '<=', $endDate);
        }

        $orders = $query->with('items.product', 'items.product.category')->get();

        $productSales = [];

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $productId = $item->product_id;
                $productName = $item->product->name;

                if (!isset($productSales[$productId])) {
                    $productSales[$productId] = [
                        'product_id' => $productId,
                        'product_name' => $productName,
                        'category' => $item->product->category->name,
                        'units_sold' => 0,
                        'total_revenue' => 0,
                        'total_discount' => 0,
                        'orders_count' => 0,
                    ];
                }

                $productSales[$productId]['units_sold'] += $item->quantity;
                $productSales[$productId]['total_revenue'] += $item->line_total;
                $productSales[$productId]['total_discount'] += ($item->quantity * $item->unit_price * $item->discount_percent / 100);
                $productSales[$productId]['orders_count']++;
            }
        }

        return array_values($productSales);
    }

    /**
     * Get active licenses report
     */
    public function getActiveLicensesReport(): array
    {
        $licenses = LicenseKey::active()->with('product', 'productLicense.licenseType')->get();

        $report = [
            'total_active_licenses' => $licenses->count(),
            'by_license_type' => [],
            'by_product' => [],
            'by_customer' => [],
        ];

        foreach ($licenses as $license) {
            // By license type
            $licenseType = $license->productLicense->licenseType->name;
            if (!isset($report['by_license_type'][$licenseType])) {
                $report['by_license_type'][$licenseType] = 0;
            }
            $report['by_license_type'][$licenseType]++;

            // By product
            $productName = $license->product->name;
            if (!isset($report['by_product'][$productName])) {
                $report['by_product'][$productName] = 0;
            }
            $report['by_product'][$productName]++;

            // By customer
            if ($license->customer_email) {
                if (!isset($report['by_customer'][$license->customer_email])) {
                    $report['by_customer'][$license->customer_email] = [
                        'name' => $license->customer_name,
                        'count' => 0,
                    ];
                }
                $report['by_customer'][$license->customer_email]['count']++;
            }
        }

        return $report;
    }

    /**
     * Get license expiration report
     */
    public function getLicenseExpirationReport(): array
    {
        $activeLicenses = LicenseKey::where('is_activated', true)
            ->where('deactivated_at', null)
            ->whereNotNull('expires_at')
            ->with('product')
            ->get();

        $expiredSoon = [];
        $expiredLate = [];
        $alreadyExpired = [];

        foreach ($activeLicenses as $license) {
            $data = [
                'license_key' => $license->license_key,
                'product_name' => $license->product->name,
                'customer_name' => $license->customer_name,
                'expires_at' => $license->expires_at,
                'days_until_expiry' => $license->expires_at->diffInDays(now()),
            ];

            if ($license->expires_at < now()) {
                $alreadyExpired[] = $data;
            } elseif ($license->isExpiringSoon()) {
                $expiredSoon[] = $data;
            } else {
                $expiredLate[] = $data;
            }
        }

        return [
            'total_licenses_with_expiry' => $activeLicenses->count(),
            'expiring_soon' => $expiredSoon,
            'expiring_later' => $expiredLate,
            'already_expired' => $alreadyExpired,
        ];
    }

    /**
     * Get product usage overview (basic)
     */
    public function getProductUsageOverview(): array
    {
        $products = Product::active()->with('licenseKeys', 'salesOrderItems')->get();

        $overview = [];

        foreach ($products as $product) {
            $overview[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_code' => $product->product_code,
                'total_licenses_issued' => $product->licenseKeys()->count(),
                'active_licenses' => $product->licenseKeys()->active()->count(),
                'deactivated_licenses' => $product->licenseKeys()->where('deactivated_at', '!=', null)->count(),
                'total_units_sold' => $product->salesOrderItems()->sum('quantity'),
                'activation_rate' => $product->licenseKeys()->count() > 0
                    ? round(($product->licenseKeys()->active()->count() / $product->licenseKeys()->count()) * 100, 2)
                    : 0,
            ];
        }

        return $overview;
    }

    /**
     * Get revenue report by date range
     */
    public function getRevenueReport(
        ?Carbon $startDate = null,
        ?Carbon $endDate = null,
        string $groupBy = 'day' // day, week, month, year
    ): array {
        $query = SalesOrder::completed();

        if ($startDate) {
            $query->where('completed_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('completed_at', '<=', $endDate);
        }

        $orders = $query->get();

        $revenue = [];

        foreach ($orders as $order) {
            $date = $order->completed_at;

            $key = match ($groupBy) {
                'week' => $date->format('Y-W'),
                'month' => $date->format('Y-m'),
                'year' => $date->format('Y'),
                default => $date->format('Y-m-d'),
            };

            if (!isset($revenue[$key])) {
                $revenue[$key] = [
                    'period' => $key,
                    'total_orders' => 0,
                    'total_revenue' => 0,
                    'total_discount' => 0,
                ];
            }

            $revenue[$key]['total_orders']++;
            $revenue[$key]['total_revenue'] += $order->total_amount;
            $revenue[$key]['total_discount'] += $order->discount_amount;
        }

        return array_values($revenue);
    }

    /**
     * Get customer metrics
     */
    public function getCustomerMetrics(): array
    {
        $orders = SalesOrder::completed()->get();

        return [
            'total_customers' => $orders->pluck('customer_email')->unique()->count(),
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total_amount'),
            'average_order_value' => $orders->count() > 0 ? $orders->sum('total_amount') / $orders->count() : 0,
            'repeat_customers' => $this->getRepeatCustomers($orders),
        ];
    }

    /**
     * Get repeat customers
     */
    private function getRepeatCustomers($orders): int
    {
        return $orders->groupBy('customer_email')
            ->filter(fn($group) => $group->count() > 1)
            ->count();
    }
}
