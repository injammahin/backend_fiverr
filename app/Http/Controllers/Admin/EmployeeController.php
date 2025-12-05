<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    /**
     * GET /admin/employees
     */
    public function index()
    {
        return User::where('role', 'employee')
            ->with(['assignedTenants:id,company_name'])
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * POST /admin/employees
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:4',
        ]);

        $employee = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'employee',

            // Required DB fields (auto-fill)
            'company' => 'N/A',
            'username' => 'emp_' . uniqid(),

            // Optional fields
            'legal_form' => null,
            'country' => null,
            'currency' => null,
            'vat_status' => null,
            'tenant_id' => null,
        ]);

        return response()->json([
            'message' => 'Employee created successfully',
            'employee' => $employee
        ], 201);
    }

    /**
     * POST /admin/employees/{id}/assign-tenants
     */
    public function assignTenants(Request $request, $id)
    {
        $employee = User::findOrFail($id);

        if ($employee->role !== 'employee') {
            return response()->json(['message' => 'Not an employee'], 400);
        }

        $request->validate([
            'tenants' => 'required|array',
        ]);

        // Sync assigned tenants
        $employee->assignedTenants()->sync($request->tenants);

        return response()->json([
            'message' => 'Tenants assigned successfully',
            'assigned' => $employee->assignedTenants()->get()
        ]);
    }

    /**
     * DELETE /admin/employees/{id}
     */
    public function destroy($id)
    {
        $employee = User::findOrFail($id);

        if ($employee->role !== 'employee') {
            return response()->json(['message' => 'Cannot delete non-employee user'], 400);
        }

        $employee->delete();

        return response()->json(['message' => 'Employee deleted successfully']);
    }
    public function show($id)
{
    return User::with('assignedTenants:id,company_name')->findOrFail($id);
}

}
