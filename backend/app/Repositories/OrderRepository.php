<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderRepository
{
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

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage);
    }

    public function getTraderOrders(int $traderId, array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Order::where('trader_id', $traderId)
            ->with(['items.product', 'receipts'])
            ->latest();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->paginate($perPage);
    }

    public function findWithRelations(int $orderId): ?Order
    {
        return Order::with(['trader:id,name,company_name', 'items.product', 'receipts'])->find($orderId);
    }
}
