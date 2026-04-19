<?php

namespace App\Http\Controllers\Api\Trader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trader\StoreOrderRequest;
use App\Http\Requests\Trader\StoreReceiptRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request): JsonResponse
    {
        $orders = $this->orderService->getTraderOrders($request->user(), $request->integer('per_page', 20));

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

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $order = $data['type'] === 'purchase'
            ? $this->orderService->createPurchaseOrder($user, $data)
            : $this->orderService->createFreeRequestOrder($user, $data);

        return response()->json([
            'success' => true,
            'message' => 'Order submitted.',
            'data'    => new OrderResource($order),
        ], 201);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        $this->authorize('view', $order);

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => new OrderResource($order->load(['items.product', 'receipts', 'trader'])),
        ]);
    }

    public function uploadReceipt(StoreReceiptRequest $request, Order $order): JsonResponse
    {
        $this->authorize('manage', $order);

        $receipt = $this->orderService->uploadReceipt($order, $request->file('receipt'), $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Receipt uploaded.',
            'data'    => $receipt,
        ], 201);
    }
}
