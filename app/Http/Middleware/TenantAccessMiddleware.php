<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TenantAccessMiddleware
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();
        $tenantId = $request->route('tenant_id');

        if (!$tenantId) return $next($request);

        // Super admin = full access
        if ($user->role === 'super_admin') return $next($request);

        // Internal employees only see assigned tenants
        if ($user->is_employee) {
            if (!$user->assignedTenants->contains($tenantId)) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            return $next($request);
        }

        // External tenant user only sees their own tenant
        if ($user->tenantUsers->where('tenant_id', $tenantId)->count() === 0) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return $next($request);
    }

}
