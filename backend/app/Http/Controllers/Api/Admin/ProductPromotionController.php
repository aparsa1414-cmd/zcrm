<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProductPromotionRequest;
use App\Models\ProductPromotion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductPromotionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $promotions = ProductPromotion::with(['product:id,title', 'serviceRequest.trader:id,name,company_name'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => $promotions->items(),
            'meta'    => [
                'current_page' => $promotions->currentPage(),
                'per_page'     => $promotions->perPage(),
                'total'        => $promotions->total(),
            ],
        ]);
    }

    public function update(UpdateProductPromotionRequest $request, ProductPromotion $promotion): JsonResponse
    {
        $promotion->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Promotion updated.',
            'data'    => $promotion->fresh(),
        ]);
    }
}
