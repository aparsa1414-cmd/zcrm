<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(): JsonResponse
    {
        $announcements = Announcement::latest()->paginate(20);
        return response()->json(['success' => true, 'message' => null, 'data' => $announcements->items(),
            'meta' => ['current_page' => $announcements->currentPage(), 'per_page' => $announcements->perPage(), 'total' => $announcements->total()]]);
    }

    public function store(StoreAnnouncementRequest $request): JsonResponse
    {
        $announcement = Announcement::create($request->validated());
        return response()->json(['success' => true, 'message' => 'Announcement created.', 'data' => $announcement], 201);
    }

    public function update(StoreAnnouncementRequest $request, Announcement $announcement): JsonResponse
    {
        $announcement->update($request->validated());
        return response()->json(['success' => true, 'message' => 'Announcement updated.', 'data' => $announcement->fresh()]);
    }

    public function destroy(Announcement $announcement): JsonResponse
    {
        $announcement->delete();
        return response()->json(['success' => true, 'message' => 'Announcement deleted.', 'data' => null]);
    }
}
