<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TenantDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        return response()->json([
            "user" => [
                "id"       => $user->id,
                "name"     => $user->username,
                "role"     => $user->role,
                "tenant_id"=> $user->tenant_id,
            ],
            "permissions" => [
                "upload"  => optional($user->permissions)->can_upload_receipts ?? false,
                "approve" => optional($user->permissions)->can_approve_bookings ?? false,
            ],
            "widgets" => [
                "receipts" => 12, // Example values
                "pending_bills" => 4,
                "income" => 3000,
                "expenses" => 1000,
            ]
        ]);
    }
}
