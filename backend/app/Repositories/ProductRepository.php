<?php

namespace App\Repositories;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository
{
    public function searchProducts(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Product::approved()->with(['category', 'primaryMedia', 'trader:id,company_name,country']);

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->whereRaw("JSON_SEARCH(title, 'all', ?) IS NOT NULL", ['%' . $filters['search'] . '%'])
                  ->orWhereRaw("JSON_SEARCH(description, 'all', ?) IS NOT NULL", ['%' . $filters['search'] . '%']);
            });
        }

        if (!empty($filters['min_price'])) {
            $query->where('final_price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('final_price', '<=', $filters['max_price']);
        }

        if (!empty($filters['origin_country'])) {
            $query->where('origin_country', $filters['origin_country']);
        }

        if (!empty($filters['currency'])) {
            $query->where('currency', $filters['currency']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function filterByCategory(int $categoryId, int $perPage = 20): LengthAwarePaginator
    {
        return Product::approved()
            ->where('category_id', $categoryId)
            ->with(['category', 'primaryMedia'])
            ->latest()
            ->paginate($perPage);
    }

    public function getPendingForAdmin(int $perPage = 20): LengthAwarePaginator
    {
        return Product::pending()
            ->with(['trader:id,name,company_name,email', 'category', 'primaryMedia'])
            ->latest()
            ->paginate($perPage);
    }

    public function getAllForAdmin(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Product::with(['trader:id,name,company_name', 'category'])->latest();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['trader_id'])) {
            $query->where('trader_id', $filters['trader_id']);
        }

        return $query->paginate($perPage);
    }

    public function getTraderProducts(int $traderId, int $perPage = 20): LengthAwarePaginator
    {
        return Product::where('trader_id', $traderId)
            ->with(['category', 'primaryMedia'])
            ->latest()
            ->paginate($perPage);
    }

    public function loadWithMedia(Product $product): Product
    {
        return $product->load(['category', 'media', 'trader:id,company_name,country']);
    }
}
