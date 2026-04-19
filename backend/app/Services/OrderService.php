<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderStatusChanged;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    public function __construct(private readonly MediaService $mediaService) {}

    public function createPurchaseOrder(User $trader, array $data): Order
    {
        return DB::transaction(function () use ($trader, $data) {
            $order = $trader->orders()->create([
                'type'                    => OrderType::Purchase,
                'status'                  => OrderStatus::Pending,
                'notes'                   => $data['notes'] ?? null,
                'preferred_delivery_date' => $data['preferred_delivery_date'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($item['quantity'] < $product->moq) {
                    throw new \InvalidArgumentException(
                        "Quantity must be at least {$product->moq} for product: " . ($product->title['en'] ?? '')
                    );
                }

                $order->items()->create([
                    'product_id'       => $product->id,
                    'product_name'     => $product->title['en'] ?? '',
                    'product_snapshot' => [
                        'title'       => $product->title,
                        'final_price' => $product->final_price,
                        'currency'    => $product->currency,
                        'unit'        => $product->unit,
                    ],
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $product->final_price,
                    'total_price' => $product->final_price * $item['quantity'],
                    'currency'    => $product->currency,
                ]);
            }

            Log::info('order.created', [
                'order_id' => $order->id,
                'trader_id' => $trader->id,
                'type' => $order->type->value,
            ]);

            return $order->load('items.product');
        });
    }

    public function createFreeRequestOrder(User $trader, array $data): Order
    {
        $order = $trader->orders()->create([
            'type'                    => OrderType::FreeRequest,
            'status'                  => OrderStatus::Pending,
            'notes'                   => $data['notes'] ?? null,
            'preferred_delivery_date' => $data['preferred_delivery_date'] ?? null,
        ]);

        $order->items()->create([
            'product_id'   => null,
            'product_name' => $data['free_request_product_name'],
            'quantity'     => $data['quantity'] ?? 1,
            'unit_price'   => 0,
            'total_price'  => 0,
            'currency'     => 'USD',
        ]);

        Log::info('order.created', [
            'order_id' => $order->id,
            'trader_id' => $trader->id,
            'type' => $order->type->value,
        ]);

        return $order->load('items');
    }

    public function updateOrderStatus(Order $order, OrderStatus $newStatus, ?string $adminResponse = null): Order
    {
        if (!$order->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException(
                "Cannot transition order from {$order->status->value} to {$newStatus->value}"
            );
        }

        $previousStatus = $order->status->value;

        $order->update([
            'status'         => $newStatus,
            'admin_response' => $adminResponse ?? $order->admin_response,
        ]);

        $order = $order->fresh();
        $order->trader?->notify(new OrderStatusChanged($order, $previousStatus));

        Log::info('order.status_changed', [
            'order_id' => $order->id,
            'old_status' => $previousStatus,
            'new_status' => $order->status->value,
        ]);

        return $order;
    }

    public function uploadReceipt(Order $order, \Illuminate\Http\UploadedFile $file, array $data): \App\Models\OrderReceipt
    {
        $mediaData = $this->mediaService->upload($file, 'orders/receipts');

        return $order->receipts()->create([
            ...$mediaData,
            'amount'   => $data['amount'],
            'currency' => $data['currency'] ?? 'USD',
            'status'   => 'pending',
        ]);
    }

    public function verifyReceipt(\App\Models\OrderReceipt $receipt, bool $approved, ?string $adminNote = null): \App\Models\OrderReceipt
    {
        $receipt->update([
            'status'     => $approved ? 'approved' : 'rejected',
            'admin_note' => $adminNote,
        ]);

        if ($approved) {
            $this->updateOrderStatus($receipt->order, OrderStatus::Paid);
        }

        return $receipt->fresh();
    }

    public function getTraderOrders(User $trader, int $perPage = 20): LengthAwarePaginator
    {
        return $trader->orders()
            ->with(['items.product', 'receipts'])
            ->latest()
            ->paginate($perPage);
    }

    public function getAllOrders(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Order::with(['trader:id,name,company_name', 'items', 'receipts'])->latest();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['trader_id'])) {
            $query->where('trader_id', $filters['trader_id']);
        }

        return $query->paginate($perPage);
    }
}
