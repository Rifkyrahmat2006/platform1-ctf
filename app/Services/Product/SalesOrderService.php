<?php

namespace App\Services\Product;

use App\Models\Sales\SalesOrder;
use App\Models\Sales\SalesOrderItem;
use App\Models\Sales\SalesOrderLicense;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class SalesOrderService
{
    private LicenseService $licenseService;

    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }

    /**
     * Create a new sales order
     */
    public function createOrder(array $data): SalesOrder
    {
        $data['order_number'] = SalesOrder::generateOrderNumber();

        return SalesOrder::create($data);
    }

    /**
     * Add item to sales order
     */
    public function addItem(SalesOrder $order, array $itemData): SalesOrderItem
    {
        $item = $order->items()->create($itemData);
        $item->calculateLineTotal();
        $order->calculateTotals();

        return $item;
    }

    /**
     * Complete a sales order and generate licenses
     */
    public function completeOrder(SalesOrder $order): SalesOrder
    {
        // Generate licenses for each item
        foreach ($order->items as $item) {
            $this->generateLicensesForItem($order, $item);
        }

        $order->complete();

        return $order;
    }

    /**
     * Generate licenses for a sales order item
     */
    private function generateLicensesForItem(SalesOrder $order, SalesOrderItem $item): void
    {
        // Determine expiration date based on license type
        $expiresAt = $this->calculateExpirationDate($item->productLicense);

        // Generate licenses
        $licenses = $this->licenseService->generateLicense(
            $item->product_id,
            $item->product_license_id,
            $order->customer_name,
            $order->customer_email,
            $item->quantity,
            $expiresAt
        );

        // Link licenses to sales order
        foreach ($licenses as $license) {
            SalesOrderLicense::create([
                'sales_order_id' => $order->id,
                'sales_order_item_id' => $item->id,
                'license_key_id' => $license->id,
            ]);
        }
    }

    /**
     * Calculate expiration date based on license type
     */
    private function calculateExpirationDate($productLicense): ?Carbon
    {
        $licenseType = $productLicense->licenseType->name;

        return match ($licenseType) {
            'perpetual' => null,
            'subscription' => now()->addYear(), // Default 1 year subscription
            'seat-based' => null,
            'usage-based' => null,
            default => null,
        };
    }

    /**
     * Cancel a sales order
     */
    public function cancelOrder(SalesOrder $order): bool
    {
        if ($order->status !== 'pending') {
            throw new \Exception('Can only cancel pending orders');
        }

        return $order->cancel();
    }

    /**
     * Get order details with all items and licenses
     */
    public function getOrderDetails(int $orderId): ?SalesOrder
    {
        return SalesOrder::with([
            'items.product',
            'items.productLicense.licenseType',
            'licenses.licenseKey',
        ])->find($orderId);
    }

    /**
     * Get customer orders
     */
    public function getCustomerOrders(string $email): Collection
    {
        return SalesOrder::byCustomer($email)
            ->with('items.product', 'licenses.licenseKey')
            ->get();
    }

    /**
     * Calculate order summary
     */
    public function getOrderSummary(SalesOrder $order): array
    {
        return [
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'total_items' => $order->items->count(),
            'total_licenses' => $order->licenses()->count(),
            'subtotal' => $order->subtotal,
            'tax' => $order->tax_amount,
            'discount' => $order->discount_amount,
            'total' => $order->total_amount,
            'status' => $order->status,
            'completed_at' => $order->completed_at,
        ];
    }

    /**
     * Get sales summary for reporting
     */
    public function getSalesSummary(
        ?Carbon $startDate = null,
        ?Carbon $endDate = null,
        ?int $categoryId = null
    ): array {
        $query = SalesOrder::completed();

        if ($startDate) {
            $query->where('completed_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('completed_at', '<=', $endDate);
        }

        $orders = $query->with('items.product.category')->get();

        $summary = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total_amount'),
            'total_discount' => $orders->sum('discount_amount'),
            'total_tax' => $orders->sum('tax_amount'),
            'average_order_value' => $orders->count() > 0 ? $orders->sum('total_amount') / $orders->count() : 0,
        ];

        if ($categoryId) {
            $summary['category_id'] = $categoryId;
            $summary['category_revenue'] = $orders
                ->flatMap(fn($order) => $order->items)
                ->filter(fn($item) => $item->product->category_id === $categoryId)
                ->sum('line_total');
        }

        return $summary;
    }
}
