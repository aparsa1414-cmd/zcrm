<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function index(Request $request): JsonResponse
    {
        $viewer   = $request->user(); // null for public, User for authenticated traders
        $products = $this->productService->getPublicCatalog(
            $request->only('category_id', 'search', 'min_price', 'max_price'),
            $request->per_page ?? 20,
            $viewer
        );

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => ProductResource::collection($products->items()),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
            ],
        ]);
    }

    public function show(Request $request, Product $product): JsonResponse
    {
        abort_unless($product->status->value === 'approved', 404);

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => new ProductResource($product->load(['category', 'media', 'trader:id,company_name,country'])),
        ]);
    }

    public function categories(Request $request): JsonResponse
    {
        $categories = Category::with('children')->whereNull('parent_id')->get();

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => CategoryResource::collection($categories),
        ]);
    }

    public function announcements(Request $request): JsonResponse
    {
        $locale        = $request->header('Accept-Language', 'en');
        $announcements = Announcement::active()->latest()->get();

        $data = $announcements->map(fn($a) => [
            'id'         => $a->id,
            'title'      => $a->title[$locale] ?? $a->title['en'] ?? '',
            'message'    => $a->message[$locale] ?? $a->message['en'] ?? '',
            'starts_at'  => $a->starts_at,
            'expires_at' => $a->expires_at,
        ]);

        return response()->json(['success' => true, 'message' => null, 'data' => $data]);
    }

    public function articles(Request $request): JsonResponse
    {
        $locale   = $request->header('Accept-Language', 'en');
        $articles = Article::published()->latest('published_at')->paginate($request->per_page ?? 20);

        $data = collect($articles->items())->map(fn($a) => [
            'id'           => $a->id,
            'title'        => $a->title[$locale] ?? $a->title['en'] ?? '',
            'slug'         => $a->slug,
            'published_at' => $a->published_at,
        ]);

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => $data,
            'meta'    => [
                'current_page' => $articles->currentPage(),
                'per_page'     => $articles->perPage(),
                'total'        => $articles->total(),
            ],
        ]);
    }

    public function article(Request $request, Article $article): JsonResponse
    {
        abort_unless($article->status === 'published', 404);

        $locale = $request->header('Accept-Language', 'en');

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => [
                'id'           => $article->id,
                'title'        => $article->title[$locale] ?? $article->title['en'] ?? '',
                'content'      => $article->content[$locale] ?? $article->content['en'] ?? '',
                'meta_tags'    => $article->meta_tags,
                'slug'         => $article->slug,
                'published_at' => $article->published_at,
            ],
        ]);
    }
}
