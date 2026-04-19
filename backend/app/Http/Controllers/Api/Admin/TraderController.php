<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTraderRequest;
use App\Http\Requests\Admin\UpdateTraderRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TraderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $traders = User::where('role', UserRole::Trader)
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->search, fn ($query, $search) => $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%$search%")
                    ->orWhere('company_name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            }))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => UserResource::collection(collect($traders->items())),
            'meta'    => [
                'current_page' => $traders->currentPage(),
                'per_page'     => $traders->perPage(),
                'total'        => $traders->total(),
            ],
        ]);
    }

    public function store(StoreTraderRequest $request): JsonResponse
    {
        $trader = User::create([
            ...$request->validated(),
            'role'     => UserRole::Trader,
            'status'   => UserStatus::Approved,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Trader created successfully.',
            'data'    => new UserResource($trader),
        ], 201);
    }

    public function show(User $trader): JsonResponse
    {
        $this->authorize('manageTrader', $trader);

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => $trader->load(['products' => fn ($query) => $query->latest()->limit(5), 'orders' => fn ($query) => $query->latest()->limit(5)]),
        ]);
    }

    public function update(UpdateTraderRequest $request, User $trader): JsonResponse
    {
        $this->authorize('manageTrader', $trader);

        $data = $request->validated();
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $trader->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Trader updated.',
            'data'    => new UserResource($trader->fresh()),
        ]);
    }

    public function destroy(User $trader): JsonResponse
    {
        $this->authorize('manageTrader', $trader);
        $trader->delete();

        return response()->json([
            'success' => true,
            'message' => 'Trader deleted.',
            'data'    => null,
        ]);
    }

    public function toggleActive(User $trader): JsonResponse
    {
        $this->authorize('manageTrader', $trader);

        $trader->update([
            'status' => $trader->status === UserStatus::Approved
                ? UserStatus::Suspended
                : UserStatus::Approved,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Trader status updated.',
            'data'    => new UserResource($trader->fresh()),
        ]);
    }
}
