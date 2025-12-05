<?php

namespace App\Http\Middleware;

use Closure;

class TenantAdmin
{
    public function handle($request, Closure $next)
    {
        if (auth()->user()->role !== 'tenant-admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $next($request);
    }
}
