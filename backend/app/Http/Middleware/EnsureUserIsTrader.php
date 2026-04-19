<?php

namespace App\Http\Middleware;

use App\Enums\UserStatus;
use Closure;
use Illuminate\Http\Request;

class EnsureUserIsTrader
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || !$user->isTrader()) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Traders only.',
                'data'    => null,
            ], 403);
        }

        if ($user->status !== UserStatus::Approved) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is not active.',
                'data'    => null,
            ], 403);
        }

        return $next($request);
    }
}
