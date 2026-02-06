<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\SalesOrder;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private $active;
    private $route;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->active = 'Pesanan';
        $this->route = 'sales.orders';
    }

    /**
     * Display a listing of all sales orders.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $orders = SalesOrder::with(['license.licenseType', 'license.product.category'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate overdue and upcoming license expirations
        $overdueLicenses = collect();
        $upcomingLicenses = collect();
        $ordersToReset = collect();
        $now = now();
        $upcomingThreshold = now()->addDays(30);

        foreach ($orders as $order) {
            // Skip cancelled orders
            if ($order->status === 'cancelled') {
                continue;
            }

            $license = $order->license;
            if (!$license) {
                continue;
            }

            // Skip if license hasn't been activated yet
            if (!$order->activated_at) {
                continue;
            }

            // Use the model's expiresAt accessor (computed from activated_at)
            $expiresAt = $order->expiresAt;
            
            // Skip lifetime licenses (no expiration)
            if ($license->license_type_id === 1 || !$expiresAt) {
                continue;
            }

            if ($expiresAt) {
                // Check if overdue
                if ($expiresAt->isPast()) {
                    // Create a data object with expiration info BEFORE modifying the order
                    $overdueData = (object)[
                        'order' => $order,
                        'expiresAt' => $expiresAt->copy(),
                        'overdueDuration' => $expiresAt->diffForHumans($now, true),
                        'license' => $license,
                        'customer_name' => $order->customer_name,
                    ];
                    $overdueLicenses->push($overdueData);
                    
                    // Mark for reset
                    $ordersToReset->push($order);
                }
                // Check if upcoming (within next 30 days)
                elseif ($expiresAt->isFuture() && $expiresAt->lessThanOrEqualTo($upcomingThreshold)) {
                    $upcomingLicenses->push($order);
                }
            }
        }

        // Auto-reset expired licenses AFTER collecting data
        foreach ($ordersToReset as $order) {
            // $order->activated_at = null;
            $order->status = 'overdue';
            $order->save();
        }

        // Sort by expiration date
        $overdueLicenses = $overdueLicenses->sortBy(function($item) {
            return $item->expiresAt;
        })->take(12);
        
        $upcomingLicenses = $upcomingLicenses->sortBy(function($order) {
            return $order->expiresAt;
        })->take(12);

        // Process orders data for the table
        $data = $orders->map(function ($order) {
            $license = $order->license;
            $product = $license?->product;
            $category = $product?->category;
            $createdAt = $order->created_at ? $order->created_at->copy() : now();
            $expiresAt = $order->expiresAt;
                        
            $expirationLabel = $expiresAt
                ? $expiresAt->format('d M Y')
                : ($license && $license->license_type_id === 1 ? 'Seumur hidup' : '-');
            $expirationOrder = $expiresAt
                ? $expiresAt->timestamp
                : ($license && $license->license_type_id === 1 ? PHP_INT_MAX : 0);

            $billingLabel = match ($license?->license_type_id) {
                2 => 'Bulanan',
                3 => 'Tahunan',
                4 => 'Berbasis penggunaan',
                default => 'Sekali bayar',
            };

            $statusBadgeColor = $order->getStatusBadgeClass();

            return [
                'order' => $order,
                'license' => $license,
                'product' => $product,
                'category' => $category,
                'createdAt' => $createdAt,
                'expiresAt' => $expiresAt,
                'expirationLabel' => $expirationLabel,
                'expirationOrder' => $expirationOrder,
                'billingLabel' => $billingLabel,
                'statusBadgeColor' => $statusBadgeColor,
                'statusTextClass' => $statusBadgeColor === 'warning' ? 'text-dark' : 'text-white',
                'payload' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'product_name' => $product?->name,
                    'created_at_label' => $createdAt->timezone('Asia/Jakarta')->format('d M Y H:i'),
                    'expiration_label' => $expirationLabel,
                    'status' => [
                        'value' => $order->status,
                        'label' => $order->getStatusLabel(),
                        'badge' => $statusBadgeColor,
                    ],
                    'amounts' => [
                        'subtotal' => (float) $order->subtotal,
                        'discount' => (float) $order->discount_amount,
                        'tax' => (float) ($order->tax_amount ?? 0),
                        'total' => (float) $order->total_amount,
                    ],
                    'customer' => [
                        'name' => $order->customer_name,
                        'email' => $order->customer_email,
                        'phone' => $order->customer_phone,
                        'company' => $order->customer_company,
                    ],
                    'license' => [
                        'name' => $license?->licenseType?->name,
                        'billing' => $billingLabel,
                        'seat_limit' => $license?->seat_limit,
                        'usage_limit' => $license?->usage_limit,
                        'product_name' => $product?->name,
                        'category' => $category?->name,
                    ],
                    'notes' => $order->notes,
                    'update_url' => route('sales.orders.update-status', $order),
                    'delete_url' => route('sales.orders.destroy', $order),
                    'whatsapp' => $order->customer_phone,
                ],
            ];
        });

        $active = $this->active;
        $route = $this->route;

        return view('admin.sales.orders-index', compact('data', 'active', 'route', 'overdueLicenses', 'upcomingLicenses'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $order = SalesOrder::with('license.product', 'license.licenseType')
            ->findOrFail($id);

        return response()->json($order);
    }

    /**
     * Update order status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request, $id)
    {
        $route = $this->route;
        
        try {
            $request->validate([
                'status' => 'required|in:pending,running,completed,cancelled'
            ]);

            $order = SalesOrder::with('license.licenseType')->findOrFail($id);
            $oldStatus = $order->status;
            $order->status = $request->status;

            if ($request->status === 'completed') {
                $order->completed_at = now();
                $order->activated_at = null;
            } elseif ($request->status === 'pending') {
                $order->activated_at = now();
                $order->activated_at = null;
            } elseif ($request->status === 'running') {
                $order->activated_at = now();
            } elseif ($request->status === 'cancelled') {
                $order->activated_at = null;
            }

            $order->save();

            // Record revenue transaction
            $revenueService = new \App\Services\Sales\RevenueService();
            $revenueService->recordRevenue($order, $request->status, $oldStatus);

            return redirect()->route($route . '.index')
                ->with('success', 'Status pesanan ' . $order->order_number . ' berhasil diubah dari ' . $oldStatus . ' menjadi ' . $request->status);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengubah status pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Delete the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $order = SalesOrder::findOrFail($id);
            $orderNumber = $order->order_number;
            $order->delete();

            return redirect()->route('admin.orders.index')
                ->with('success', 'Pesanan ' . $orderNumber . ' berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus pesanan: ' . $e->getMessage());
        }
    }
}
