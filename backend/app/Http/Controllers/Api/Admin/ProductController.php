<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveProductRequest;
use App\Http\Requests\Admin\RejectProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function index(Request $request): JsonResponse
    {
        $products = $this->productService->getAdminProducts(
            $request->only('status', 'trader_id', 'category_id'),
            $request->integer('per_page', 20)
        );

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => $products->items(),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
            ],
        ]);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => $product->load(['trader:id,name,company_name,email', 'category', 'media']),
        ]);
    }

    public function approve(ApproveProductRequest $request, Product $product): JsonResponse
    {
        $product = $this->productService->approveProduct(
            $product,
            $request->margin_percentage,
            $request->admin_notes
        );

        return response()->json([
            'success' => true,
            'message' => 'Product approved.',
            'data'    => $product,
        ]);
    }

    public function reject(RejectProductRequest $request, Product $product): JsonResponse
    {
        $product = $this->productService->rejectProduct($product, $request->admin_notes);

        return response()->json([
            'success' => true,
            'message' => 'Product rejected.',
            'data'    => $product,
        ]);
    }
}
