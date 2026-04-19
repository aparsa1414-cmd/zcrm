<?php

namespace App\Http\Controllers\Api\Trader;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommercialContentResource;
use App\Models\CommercialContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommercialContentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $contents = CommercialContent::whereHas('serviceRequest', fn ($query) => $query->where('trader_id', $request->user()->id))
            ->where('status', 'approved')
            ->with('serviceRequest:id,service_type,status')
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => CommercialContentResource::collection(collect($contents->items())),
            'meta'    => [
                'current_page' => $contents->currentPage(),
                'per_page'     => $contents->perPage(),
                'total'        => $contents->total(),
            ],
        ]);
    }

    public function show(Request $request, CommercialContent $content): JsonResponse
    {
        $this->authorize('view', $content);
        abort_if($content->status !== 'approved', 403);

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => new CommercialContentResource($content->load('serviceRequest:id,service_type,status')),
        ]);
    }
}
