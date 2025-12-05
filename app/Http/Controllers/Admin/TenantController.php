<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    // GET /admin/tenants
    public function index()
    {
        // Load tenant admin user for each tenant
        $tenants = Tenant::with(['users' => function ($q) {
            $q->select('id', 'username', 'password_plain', 'tenant_id');
        }])->get();

        // Format data sent to frontend
        return $tenants->map(function ($t) {
            $admin = $t->users->first(); // tenant admin user

            return [
                'id' => $t->id,
                'company_name' => $t->company_name,
                'address' => $t->address,
                'country' => $t->country,
                'currency' => $t->currency,

                // Send login credentials to frontend
                'username' => $admin->username ?? null,
                'password' => $admin->password_plain ?? null,
            ];
        });
    }

    // POST /admin/tenants
    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:150',
            'country' => 'nullable|string',
            'currency' => 'nullable|string|max:4',
        ]);

        // 1. Create Tenant
        $tenant = Tenant::create([
            'company_name' => $request->company_name,
            'address' => $request->address,
            'country' => $request->country,
            'currency' => $request->currency ?? 'CHF',
        ]);

        // 2. Auto-create tenant admin user
        $username = "tenant_{$tenant->id}";
        $email = "tenant_{$tenant->id}@noemail.local";
        $passwordPlain = "123456"; // default or random

        $user = User::create([
            'username' => $username,
            'email' => $email,
            'password' => bcrypt($passwordPlain),
            'password_plain' => $passwordPlain,   // 👈 stored
            'role' => 'tenant-admin',
            'tenant_id' => $tenant->id,
            'company' => $tenant->company_name,
        ]);

        return response()->json([
            'message' => 'Tenant created successfully',
            'tenant' => $tenant,
            'login_credentials' => [
                'username' => $username,
                'password' => $passwordPlain,
                'email' => $email
            ]
        ]);
    }

    // GET /admin/tenants/{id}
    public function show($id)
    {
        return Tenant::findOrFail($id);
    }

    // PUT /admin/tenants/{id}
    public function update(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);

        $tenant->update([
            'company_name' => $request->company_name,
            'address' => $request->address,
            'country' => $request->country,
            'currency' => $request->currency,
        ]);

        return response()->json([
            'message' => 'Tenant updated successfully',
            'tenant' => $tenant
        ]);
    }

    // DELETE /admin/tenants/{id}
    public function destroy($id)
    {
        $tenant = Tenant::findOrFail($id);

        if ($tenant->employees()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete tenant — employees still assigned.'
            ], 400);
        }

        // delete users
        User::where('tenant_id', $tenant->id)->delete();

        // delete tenant
        $tenant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tenant deleted successfully.'
        ]);
    }
}
