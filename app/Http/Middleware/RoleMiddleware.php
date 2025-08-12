<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        // Pastikan user login
        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Cek apakah role_id user ada di daftar role yang diizinkan
        if (!in_array($user->role_id, $roles)) {
            return response()->json([
                'status' => 403,
                'message' => 'Access denied'
            ], 403);
        }

        return $next($request);
    }
}
