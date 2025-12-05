<?php

namespace App\Http\Middleware;

use Closure;

class TenantAccess
{
    public function handle($request, Closure $next)
    {
        if (!auth()->user() || !auth()->user()->tenant_id) {
            return response()->json(['message' => 'No tenant access'], 403);
        }

        return $next($request);
    }
}
