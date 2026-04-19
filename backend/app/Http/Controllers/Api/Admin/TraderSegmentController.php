<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSegmentTraderRequest;
use App\Http\Requests\Admin\StoreTraderSegmentRequest;
use App\Http\Requests\Admin\SyncTraderSegmentRequest;
use App\Http\Requests\Admin\UpdateTraderSegmentRequest;
use App\Models\TraderSegment;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class TraderSegmentController extends Controller
{
    public function index(): JsonResponse
    {
        $segments = TraderSegment::withCount('traders')->get();

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => $segments,
        ]);
    }

    public function store(StoreTraderSegmentRequest $request): JsonResponse
    {
        $segment = TraderSegment::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Segment created.',
            'data'    => $segment,
        ], 201);
    }

    public function show(TraderSegment $segment): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => $segment->load('traders:id,name,company_name,email,country'),
        ]);
    }

    public function update(UpdateTraderSegmentRequest $request, TraderSegment $segment): JsonResponse
    {
        $segment->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Segment updated.',
            'data'    => $segment->fresh(),
        ]);
    }

    public function destroy(TraderSegment $segment): JsonResponse
    {
        $segment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Segment deleted.',
            'data'    => null,
        ]);
    }

    public function syncTraders(SyncTraderSegmentRequest $request, TraderSegment $segment): JsonResponse
    {
        $traderIds = User::query()
            ->whereIn('id', $request->validated('trader_ids'))
            ->where('role', 'trader')
            ->pluck('id')
            ->all();

        $segment->traders()->sync($traderIds);

        return response()->json([
            'success' => true,
            'message' => 'Segment members updated.',
            'data'    => $segment->load('traders:id,name,company_name'),
        ]);
    }

    public function addTrader(StoreSegmentTraderRequest $request, TraderSegment $segment): JsonResponse
    {
        $trader = User::findOrFail($request->validated('trader_id'));
        abort_if($trader->isAdmin(), 422);

        $segment->traders()->syncWithoutDetaching([$trader->id]);

        return response()->json([
            'success' => true,
            'message' => 'Trader added to segment.',
            'data'    => $segment->load('traders:id,name,company_name'),
        ]);
    }

    public function removeTrader(StoreSegmentTraderRequest $request, TraderSegment $segment): JsonResponse
    {
        $segment->traders()->detach($request->validated('trader_id'));

        return response()->json([
            'success' => true,
            'message' => 'Trader removed from segment.',
            'data'    => $segment->load('traders:id,name,company_name'),
        ]);
    }
}
