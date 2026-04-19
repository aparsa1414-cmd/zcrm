<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\UpdateLanguageRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (!$user || !Hash::check($request->validated('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (!$user->isApproved()) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is not approved yet.',
                'data'    => null,
            ], 403);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'data'    => [
                'token' => $token,
                'user'  => new UserResource($user),
            ],
        ]);
    }

    public function logout(\Illuminate\Http\Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
            'data'    => null,
        ]);
    }

    public function me(\Illuminate\Http\Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => new UserResource($request->user()),
        ]);
    }

    public function updateLanguage(UpdateLanguageRequest $request): JsonResponse
    {
        $request->user()->update(['preferred_language' => $request->validated('language')]);

        return response()->json([
            'success' => true,
            'message' => 'Language updated.',
            'data'    => new UserResource($request->user()->fresh()),
        ]);
    }
}
