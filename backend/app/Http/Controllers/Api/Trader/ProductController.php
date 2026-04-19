<?php

namespace App\Http\Controllers\Api\Trader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trader\StoreProductRequest;
use App\Http\Requests\Trader\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function index(Request $request): JsonResponse
    {
        $products = $this->productService->getTraderProducts($request->user(), $request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => ProductResource::collection(collect($products->items())),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
            ],
        ]);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['media'] = $request->file('media', []);

        $product = $this->productService->createProduct($request->user(), $data);

        return response()->json([
            'success' => true,
            'message' => 'Product submitted for review.',
            'data'    => new ProductResource($product),
        ], 201);
    }

    public function show(Request $request, Product $product): JsonResponse
    {
        $this->authorize('manage', $product);

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => new ProductResource($product->load(['category', 'media', 'primaryMedia'])),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $this->authorize('manage', $product);

        $product = $this->productService->updateProduct($product, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Product updated.',
            'data'    => new ProductResource($product),
        ]);
    }

    public function destroy(Request $request, Product $product): JsonResponse
    {
        $this->authorize('manage', $product);

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted.',
            'data'    => null,
        ]);
    }
}
