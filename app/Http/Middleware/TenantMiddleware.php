<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        // must be a tenant user
        if ($user && $user->role === 'tenant-admin') {
            return $next($request);
        }

        return response()->json(['message' => 'Unauthorized tenant'], 403);
    }
}
