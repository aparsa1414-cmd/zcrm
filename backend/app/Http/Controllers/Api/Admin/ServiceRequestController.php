<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveServiceRequestRequest;
use App\Http\Requests\Admin\StoreServiceRequestExecuteRequest;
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
        $requests = $this->service->getAllRequests(
            $request->only('status', 'service_type', 'trader_id'),
            $request->integer('per_page', 20)
        );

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

    public function show(ServiceRequest $serviceRequest): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => new ServiceRequestResource($serviceRequest->load([
                'trader:id,name,company_name',
                'product.category',
                'product.media',
                'languages',
                'adCampaign',
                'productPromotion',
                'commercialContent',
            ])),
        ]);
    }

    public function approve(ApproveServiceRequestRequest $request, ServiceRequest $serviceRequest): JsonResponse
    {
        $result = $this->service->approveRequest($serviceRequest, $request->validated('admin_notes'));

        return response()->json([
            'success' => true,
            'message' => 'Request approved.',
            'data'    => new ServiceRequestResource($result),
        ]);
    }

    public function reject(ApproveServiceRequestRequest $request, ServiceRequest $serviceRequest): JsonResponse
    {
        $result = $this->service->rejectRequest($serviceRequest, $request->validated('admin_notes'));

        return response()->json([
            'success' => true,
            'message' => 'Request rejected.',
            'data'    => new ServiceRequestResource($result),
        ]);
    }

    public function start(StoreServiceRequestExecuteRequest $request, ServiceRequest $serviceRequest): JsonResponse
    {
        $result = $this->service->startExecution($serviceRequest, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Execution started.',
            'data'    => new ServiceRequestResource($result),
        ]);
    }

    public function complete(ServiceRequest $serviceRequest): JsonResponse
    {
        $result = $this->service->completeRequest($serviceRequest);

        return response()->json([
            'success' => true,
            'message' => 'Request completed.',
            'data'    => new ServiceRequestResource($result),
        ]);
    }
}
