<?php

namespace App\Http\Controllers\Api\Trader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trader\StoreServiceRequestRequest;
use App\Http\Resources\ServiceRequestResource;
use App\Models\ServiceRequest;
use App\Services\ServiceRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function __construct(private readonly ServiceRequestService $service) {}

    public function index(Request $request): JsonResponse
    {
        $requests = $this->service->getTraderRequests($request->user(), $request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => ServiceRequestResource::collection(collect($requests->items())),
            'meta'    => [
                'current_page' => $requests->currentPage(),
                'per_page'     => $requests->perPage(),
                'total'        => $requests->total(),
            ],
        ]);
    }

    public function store(StoreServiceRequestRequest $request): JsonResponse
    {
        $serviceRequest = $this->service->createRequest($request->user(), $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Service request submitted.',
            'data'    => new ServiceRequestResource($serviceRequest),
        ], 201);
    }

    public function show(Request $request, ServiceRequest $serviceRequest): JsonResponse
    {
        $this->authorize('view', $serviceRequest);

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => new ServiceRequestResource($serviceRequest->load([
                'product.category',
                'product.media',
                'languages',
                'adCampaign',
                'productPromotion',
                'commercialContent',
            ])),
        ]);
    }
}
