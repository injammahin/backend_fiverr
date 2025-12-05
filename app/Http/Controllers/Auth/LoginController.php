<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Tenant;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required',
            'password' => 'required'
        ]);

        // Find user by username or email
        $user = User::where('username', $request->login)
            ->orWhere('email', $request->login)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Create Sanctum token
        $token = $user->createToken('api_token')->plainTextToken;

        // ------------------------------
        // ROLE → TENANT ASSIGNMENT
        // ------------------------------
        $assignedTenants = [];

        if ($user->role === "super_admin") {
            $assignedTenants = Tenant::all(['id','company_name AS name','address','country','currency']);
        }

        else if ($user->role === "employee") {
            $assignedTenants = $user->assignedTenants;
        }

        else if ($user->role === "tenant-admin") {
            if ($user->tenant) {
                $assignedTenants = [[
                    "id"       => $user->tenant->id,
                    "name"     => $user->tenant->company_name,
                    "address"  => $user->tenant->address,
                    "country"  => $user->tenant->country,
                    "currency" => $user->tenant->currency,
                ]];
            }
        }

        // ⭐ FIX FOR BOSS / ACCOUNTANT / ASSISTANT  
        else if (in_array($user->role, ['boss','accountant','assistant'])) {
            if ($user->tenant) {
                $assignedTenants = [[
                    "id"       => $user->tenant->id,
                    "name"     => $user->tenant->company_name,
                    "address"  => $user->tenant->address,
                    "country"  => $user->tenant->country,
                    "currency" => $user->tenant->currency,
                ]];
            }
        }

        return response()->json([
            "message" => "Login successful",
            "token"   => $token,
            "user"    => $user,
            "role"    => $user->role,
            "tenants" => $assignedTenants
        ]);
    }


}
