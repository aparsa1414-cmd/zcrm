<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderRequest;
use App\Http\Requests\Admin\VerifyReceiptRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderReceipt;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request): JsonResponse
    {
        $orders = $this->orderService->getAllOrders(
            $request->only('status', 'type', 'trader_id'),
            $request->integer('per_page', 20)
        );

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => OrderResource::collection(collect($orders->items())),
            'meta'    => [
                'current_page' => $orders->currentPage(),
                'per_page'     => $orders->perPage(),
                'total'        => $orders->total(),
            ],
        ]);
    }

    public function show(Order $order): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => new OrderResource($order->load(['trader:id,name,company_name', 'items.product', 'receipts'])),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order): JsonResponse
    {
        $order = $this->orderService->updateOrderStatus(
            $order,
            OrderStatus::from($request->validated('status')),
            $request->validated('admin_response')
        );

        return response()->json([
            'success' => true,
            'message' => 'Order status updated.',
            'data'    => new OrderResource($order),
        ]);
    }

    public function verifyReceipt(VerifyReceiptRequest $request, OrderReceipt $receipt): JsonResponse
    {
        $receipt = $this->orderService->verifyReceipt(
            $receipt,
            $request->validated('approved'),
            $request->validated('admin_note')
        );

        return response()->json([
            'success' => true,
            'message' => 'Receipt ' . ($request->validated('approved') ? 'approved' : 'rejected') . '.',
            'data'    => $receipt,
        ]);
    }

    public function dashboard(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => [
                'pending_orders'    => Order::where('status', OrderStatus::Pending)->count(),
                'processing_orders' => Order::where('status', OrderStatus::Processing)->count(),
                'total_orders'      => Order::count(),
            ],
        ]);
    }
}
