<?php
namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TenantUserPermission;
use Illuminate\Http\Request;

class TenantUserController extends Controller
{
    public function index()
    {
        $users = User::where('tenant_id', auth()->user()->tenant_id)
            ->whereIn('role', ['boss', 'accountant', 'assistant'])
            ->with('permissions')
            ->get();

        return $users;
    }


    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'role'     => 'required|in:boss,accountant,assistant',
        ]);

        $tenantId = auth()->user()->tenant_id;

        // Only 1 boss, 1 accountant, 1 assistant allowed
        $exists = User::where('tenant_id', $tenantId)
            ->where('role', $request->role)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => "A {$request->role} already exists for this tenant."
            ], 400);
        }

        $password = '123456';

        $user = User::create([
            'username'  => $request->username,
            'email'     => "{$request->username}@tenant.local",
            'password'  => bcrypt($password),
            'password_plain' => $password, 
            'tenant_id' => $tenantId,
            'role'      => $request->role,
        ]);

        // 🔥 IMPORTANT: Create permissions row automatically
        TenantUserPermission::create([
            'user_id' => $user->id,
            'can_upload_receipts' => 0,
            'can_approve_bookings' => 0,
        ]);

        return response()->json([
            'message' => 'User created',
            'user'    => $user,
            'password' => $password
        ], 201);
    }

    public function credentials($id)
    {
        $user = User::where('tenant_id', auth()->user()->tenant_id)
                    ->where('id', $id)
                    ->firstOrFail();

        return response()->json([
            'username' => $user->username,
            'email'    => $user->email,
            'password' => $user->password_plain,
            'role'     => $user->role,
        ]);
    }


    public function updatePermissions(Request $request, $id)
    {
        $permission = TenantUserPermission::firstOrCreate(
            ['user_id' => $id],
            ['can_upload_receipts' => 0, 'can_approve_bookings' => 0]
        );

        if ($request->has('can_upload_receipts')) {
            $permission->can_upload_receipts = $request->boolean('can_upload_receipts');
        }

        if ($request->has('can_approve_bookings')) {
            $permission->can_approve_bookings = $request->boolean('can_approve_bookings');
        }

        $permission->save();

        return response()->json([
            "message" => "Permissions updated",
            "permissions" => $permission
        ]);
    }



    public function destroy($id)
    {
        $user = User::where('tenant_id', auth()->user()->tenant_id)->findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'User deleted']);
    }
}
