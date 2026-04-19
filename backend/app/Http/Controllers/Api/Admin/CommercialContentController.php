<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCommercialContentRequest;
use App\Http\Requests\Admin\UpdateCommercialContentRequest;
use App\Models\CommercialContent;
use App\Models\ServiceRequest;
use Illuminate\Http\JsonResponse;

class CommercialContentController extends Controller
{
    public function store(StoreCommercialContentRequest $request, ServiceRequest $serviceRequest): JsonResponse
    {
        $content = $serviceRequest->commercialContent()->updateOrCreate(
            ['service_request_id' => $serviceRequest->id],
            [...$request->validated(), 'status' => 'draft']
        );

        return response()->json([
            'success' => true,
            'message' => 'Content saved.',
            'data'    => $content,
        ], 201);
    }

    public function update(UpdateCommercialContentRequest $request, CommercialContent $content): JsonResponse
    {
        $content->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Content updated.',
            'data'    => $content->fresh(),
        ]);
    }
}
