<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdCampaignRequest;
use App\Models\AdCampaign;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdCampaignController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $campaigns = AdCampaign::with('serviceRequest.trader:id,name,company_name')
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => $campaigns->items(),
            'meta'    => [
                'current_page' => $campaigns->currentPage(),
                'per_page'     => $campaigns->perPage(),
                'total'        => $campaigns->total(),
            ],
        ]);
    }

    public function update(StoreAdCampaignRequest $request, AdCampaign $campaign): JsonResponse
    {
        $campaign->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Campaign updated.',
            'data'    => $campaign->fresh(),
        ]);
    }
}
