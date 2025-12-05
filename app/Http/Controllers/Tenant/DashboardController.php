<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TenantUserPermission;

class DashboardController extends Controller
{
    public function index($tenantId)
    {
        $user = auth()->user();

        // Prevent users from accessing other tenant dashboards
        if ($user->tenant_id != $tenantId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $permissions = TenantUserPermission::where('user_id', $user->id)->first();

        return response()->json([
            "user" => [
                "id" => $user->id,
                "username" => $user->username,
                "role" => $user->role
            ],
            "permissions" => [
                "upload" => $permissions?->can_upload_receipts == 1,
                "approve" => $permissions?->can_approve_bookings == 1
            ]
        ]);
    }
}
