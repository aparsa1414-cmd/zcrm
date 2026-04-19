<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreArticleRequest;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $articles = Article::with('author:id,name')->latest()->paginate($request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => $articles->items(),
            'meta'    => [
                'current_page' => $articles->currentPage(),
                'per_page'     => $articles->perPage(),
                'total'        => $articles->total(),
            ],
        ]);
    }

    public function store(StoreArticleRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['author_id'] = $request->user()->id;

        $article = Article::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Article created.',
            'data'    => $article,
        ], 201);
    }

    public function show(Article $article): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => $article->load('author:id,name'),
        ]);
    }

    public function update(StoreArticleRequest $request, Article $article): JsonResponse
    {
        $data = $request->validated();
        unset($data['author_id']);

        $article->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Article updated.',
            'data'    => $article->fresh(),
        ]);
    }

    public function destroy(Article $article): JsonResponse
    {
        $article->delete();

        return response()->json([
            'success' => true,
            'message' => 'Article deleted.',
            'data'    => null,
        ]);
    }

    public function publish(Article $article): JsonResponse
    {
        $article->update(['status' => 'published', 'published_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Article published.',
            'data'    => $article->fresh(),
        ]);
    }
}
