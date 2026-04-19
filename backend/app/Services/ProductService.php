<?php

namespace App\Services;

use App\Enums\ProductStatus;
use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function __construct(private readonly MediaService $mediaService) {}

    public function createProduct(User $trader, array $data): Product
    {
        $product = $trader->products()->create([
            'category_id'       => $data['category_id'] ?? null,
            'title'             => $data['title'],
            'description'       => $data['description'] ?? null,
            'base_price'        => $data['base_price'],
            'margin_percentage' => 0,
            'currency'          => $data['currency'] ?? 'USD',
            'moq'               => $data['moq'] ?? 1,
            'unit'              => $data['unit'],
            'specifications'    => $data['specifications'] ?? null,
            'origin_country'    => $data['origin_country'] ?? null,
            'status'            => ProductStatus::Pending,
        ]);

        if (!empty($data['media'])) {
            $this->attachMedia($product, $data['media']);
        }

        return $product->load('media', 'category');
    }

    public function updateProduct(Product $product, array $data): Product
    {
        $product->update(array_filter($data, fn ($value) => $value !== null));

        return $product->fresh(['media', 'category']);
    }

    public function approveProduct(Product $product, float $marginPercentage, ?string $adminNotes = null): Product
    {
        $product->update([
            'status'            => ProductStatus::Approved,
            'margin_percentage' => $marginPercentage,
            'final_price'       => $product->base_price + ($product->base_price * $marginPercentage / 100),
            'admin_notes'       => $adminNotes,
        ]);

        return $product->fresh();
    }

    public function rejectProduct(Product $product, string $adminNotes): Product
    {
        $product->update([
            'status'      => ProductStatus::Rejected,
            'admin_notes' => $adminNotes,
        ]);

        return $product->fresh();
    }

    public function attachMedia(Product $product, array $files, bool $setFirstAsPrimary = true): void
    {
        $isFirst = $setFirstAsPrimary && $product->media()->count() === 0;

        foreach ($files as $index => $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            $mediaData = $this->mediaService->upload($file, 'products/images');
            $product->media()->create([
                ...$mediaData,
                'media_type' => $this->mediaService->isVideo($file) ? 'video' : 'image',
                'is_primary' => $isFirst && $index === 0,
            ]);
        }
    }

    public function deleteMedia(ProductMedia $media): void
    {
        $this->mediaService->delete($media->file_path, $media->disk);
        $media->delete();
    }

    public function getAdminProducts(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Product::query()
            ->with(['trader', 'category', 'primaryMedia'])
            ->latest();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['trader_id'])) {
            $query->where('trader_id', $filters['trader_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        return $query->paginate($perPage);
    }

    public function getPendingProducts(int $perPage = 20): LengthAwarePaginator
    {
        return Product::pending()
            ->with(['trader', 'category', 'primaryMedia'])
            ->latest()
            ->paginate($perPage);
    }

    public function getTraderProducts(User $trader, int $perPage = 20): LengthAwarePaginator
    {
        return $trader->products()
            ->with(['category', 'primaryMedia'])
            ->latest()
            ->paginate($perPage);
    }

    public function getPublicCatalog(array $filters = [], int $perPage = 20, ?User $viewer = null): LengthAwarePaginator
    {
        $query = Product::approved()->with(['category', 'primaryMedia', 'trader:id,company_name,country']);

        if ($viewer && $viewer->isTrader()) {
            $query->visibleToTrader($viewer);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($query) use ($filters) {
                $query->whereRaw("JSON_SEARCH(title, 'all', ?) IS NOT NULL", ['%' . $filters['search'] . '%']);
            });
        }

        if (!empty($filters['min_price'])) {
            $query->where('final_price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('final_price', '<=', $filters['max_price']);
        }

        return $query->latest()->paginate($perPage);
    }
}
