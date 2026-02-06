<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreSalesOrderRequest;
use App\Models\Sales\SalesOrder;
use App\Services\Product\SalesOrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalesOrderController extends Controller
{
    private SalesOrderService $salesOrderService;

    public function __construct(SalesOrderService $salesOrderService)
    {
        $this->salesOrderService = $salesOrderService;
    }

    /**
     * Get all sales orders
     */
    public function index(Request $request): JsonResponse
    {
        $query = SalesOrder::with('items.product', 'licenses.licenseKey');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('customer_email')) {
            $query->where('customer_email', $request->customer_email);
        }

        if ($request->has('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }

    /**
     * Create a new sales order
     */
    public function store(StoreSalesOrderRequest $request): JsonResponse
    {
        $orderData = [
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'customer_company' => $request->customer_company,
            'discount_amount' => $request->discount_amount ?? 0,
            'notes' => $request->notes,
        ];

        $order = $this->salesOrderService->createOrder($orderData);

        // Add items
        foreach ($request->items as $itemData) {
            $this->salesOrderService->addItem($order, $itemData);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sales order created successfully',
            'data' => $order->load('items', 'licenses'),
        ], 201);
    }

    /**
     * Get sales order details
     */
    public function show(SalesOrder $order): JsonResponse
    {
        $order = $this->salesOrderService->getOrderDetails($order->id);

        return response()->json([
            'success' => true,
            'data' => $order,
        ]);
    }

    /**
     * Complete a sales order
     */
    public function complete(SalesOrder $order): JsonResponse
    {
        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Order must be in pending status to complete',
            ], 422);
        }

        $order = $this->salesOrderService->completeOrder($order);

        return response()->json([
            'success' => true,
            'message' => 'Sales order completed and licenses generated',
            'data' => $order->load('items', 'licenses'),
        ]);
    }

    /**
     * Cancel a sales order
     */
    public function cancel(SalesOrder $order): JsonResponse
    {
        try {
            $this->salesOrderService->cancelOrder($order);

            return response()->json([
                'success' => true,
                'message' => 'Sales order cancelled successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get customer orders
     */
    public function getCustomerOrders(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $orders = $this->salesOrderService->getCustomerOrders($validated['email']);

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }

    /**
     * Get order summary
     */
    public function getSummary(SalesOrder $order): JsonResponse
    {
        $summary = $this->salesOrderService->getOrderSummary($order);

        return response()->json([
            'success' => true,
            'data' => $summary,
        ]);
    }

    /**
     * Get sales summary report
     */
    public function getSalesSummary(Request $request): JsonResponse
    {
        $startDate = $request->has('date_from') ? \Carbon\Carbon::parse($request->date_from) : null;
        $endDate = $request->has('date_to') ? \Carbon\Carbon::parse($request->date_to) : null;
        $categoryId = $request->get('category_id');

        $summary = $this->salesOrderService->getSalesSummary($startDate, $endDate, $categoryId);

        return response()->json([
            'success' => true,
            'data' => $summary,
        ]);
    }
}
