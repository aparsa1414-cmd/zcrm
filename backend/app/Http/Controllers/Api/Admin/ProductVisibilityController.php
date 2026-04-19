<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProductVisibilityRequest;
use App\Models\Product;
use App\Models\ProductVisibility;
use Illuminate\Http\JsonResponse;

class ProductVisibilityController extends Controller
{
    public function index(Product $product): JsonResponse
    {
        $rules = $product->visibilityRules()->with(['trader:id,name,company_name', 'segment:id,name'])->get();

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => [
                'product_id'       => $product->id,
                'restricted'       => $rules->isNotEmpty(),
                'visibility_rules' => $rules,
            ],
        ]);
    }

    public function update(UpdateProductVisibilityRequest $request, Product $product): JsonResponse
    {
        $product->visibilityRules()->delete();

        $inserted = 0;

        foreach ($request->validated('trader_ids', []) as $traderId) {
            ProductVisibility::create([
                'product_id' => $product->id,
                'trader_id'  => $traderId,
            ]);
            $inserted++;
        }

        foreach ($request->validated('segment_ids', []) as $segmentId) {
            ProductVisibility::create([
                'product_id'        => $product->id,
                'trader_segment_id' => $segmentId,
            ]);
            $inserted++;
        }

        $message = $inserted === 0
            ? 'Product is now visible to all traders (no restrictions).'
            : "Product visibility set: {$inserted} rule(s) applied.";

        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $product->visibilityRules()->with(['trader:id,name,company_name', 'segment:id,name'])->get(),
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->visibilityRules()->delete();

        return response()->json([
            'success' => true,
            'message' => 'All visibility restrictions removed. Product is now public.',
            'data'    => null,
        ]);
    }
}
