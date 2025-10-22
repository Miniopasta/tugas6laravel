<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // pastikan user sudah login
        if (!auth()->check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // cek role user (misalnya kolom 'role' di tabel users)
        if (auth()->user()->role !== $role) {
            return response()->json(['message' => 'Forbidden, only '.$role.' can access'], 403);
        }

        return $next($request);
    }
}
