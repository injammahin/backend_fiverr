<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\ReceiptController;
use App\Http\Controllers\Tenant\TenantUserController;
use App\Http\Controllers\Tenant\DashboardController;
// Public APIs
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);

// Protected APIs (require token)
Route::middleware('auth:sanctum')->group(function () {

    // Get logged in user
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
 
    // contract
    Route::get('/contacts', [ContactController::class, 'index']);
    Route::get('/contacts/archived', [ContactController::class, 'archived']);
    Route::post('/contacts', [ContactController::class, 'store']);

    Route::get('/contacts/{id}', [ContactController::class, 'show']);
    Route::put('/contacts/{id}', [ContactController::class, 'update']);
    Route::delete('/contacts/{id}', [ContactController::class, 'destroy']);

    Route::put('/contacts/{id}/archive', [ContactController::class, 'archive']);
    Route::put('/contacts/{id}/unarchive', [ContactController::class, 'unarchive']);
    Route::get('/contracts/unarchived', [ContactController::class, 'unarchived']);
    Route::get('/contracts/{id}', [ContactController::class, 'show']);
        Route::get('/tenant/{tenantId}/contacts', [ContactController::class, 'index']);

    // Archive / Unarchive
    Route::put('/tenant/{tenantId}/contacts/{id}/archive', [ContactController::class, 'archive']);
    Route::put('/tenant/{tenantId}/contacts/{id}/unarchive', [ContactController::class, 'unarchive']);

    // CRUD
    Route::post('/tenant/{tenantId}/contacts', [ContactController::class, 'store']);
    Route::get('/tenant/{tenantId}/contacts/{id}', [ContactController::class, 'show']);
    Route::put('/tenant/{tenantId}/contacts/{id}', [ContactController::class, 'update']);
    Route::delete('/tenant/{tenantId}/contacts/{id}', [ContactController::class, 'destroy']);


       // QUOTES
    Route::get('/quotes', [QuoteController::class, 'index']);
    Route::delete('/quotes/{id}', [QuoteController::class, 'destroy']);
    Route::get('/quotes/{id}/pdf', [QuoteController::class, 'downloadPDF']);
    Route::post('/quotes/create', [QuoteController::class, 'create']);

    // QUOTES
    Route::get('/quotes/{id}', [QuoteController::class, 'show']); // load editor

    // Quote Sections
    Route::put('/quotes/{id}/items', [QuoteController::class, 'updateItems']);
    Route::put('/quotes/{id}/address', [QuoteController::class, 'updateAddress']);
    Route::put('/quotes/{id}/conditions', [QuoteController::class, 'updateConditions']);
    Route::put('/quotes/{id}/settings', [QuoteController::class, 'updateSettings']);
    Route::post('/logout', [LogoutController::class, 'logout']);





Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders/create', [OrderController::class, 'create']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::delete('/orders/{id}', [OrderController::class, 'destroy']);
    Route::get('/orders/{id}/pdf', [OrderController::class, 'downloadPDF']);

    Route::put('/orders/{id}/texts', [OrderController::class, 'updateTexts']);
    Route::put('/orders/{id}/address', [OrderController::class, 'updateAddress']);
    Route::put('/orders/{id}/conditions', [OrderController::class, 'updateConditions']);
    Route::put('/orders/{id}/settings', [OrderController::class, 'updateSettings']);
    Route::put('/orders/{id}/items', [OrderController::class, 'updateItems']);
    Route::put('/orders/{id}/partial-invoices', [OrderController::class, 'updatePartialInvoices']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    // TENANTS
    Route::get('/admin/tenants', [TenantController::class, 'index']);
    Route::post('/admin/tenants', [TenantController::class, 'store']);
    Route::get('/admin/tenants/{id}', [TenantController::class, 'show']);
    Route::put('/admin/tenants/{id}', [TenantController::class, 'update']);
    Route::delete('/admin/tenants/{id}', [TenantController::class, 'destroy']);

    // EMPLOYEES
    Route::get('/admin/employees', [EmployeeController::class, 'index']);
    Route::post('/admin/employees', [EmployeeController::class, 'store']);
    Route::get('/admin/employees/{id}', [EmployeeController::class, 'show']);
    Route::post('/admin/employees/{id}/assign-tenants', [EmployeeController::class, 'assignTenants']);
    Route::delete('/admin/employees/{id}', [EmployeeController::class, 'destroy']);

});
// EMPLOYEE ONLY
Route::middleware(['auth:sanctum', 'employee'])->group(function () {
    Route::get('/employee/assigned-tenants', function () {
        return [
            'tenants' => auth()->user()->assignedTenants()->get()
        ];
    });
});
Route::middleware(['auth:sanctum', 'tenant'])->get('/tenant/me', function () {
    $user = auth()->user();

    return response()->json([
        'tenant' => $user->tenant
    ]);
});
Route::get('/admin/stats', function () {
    return [
        'tenants' => \App\Models\Tenant::count(),
        'employees' => \App\Models\User::where('role', 'employee')->count(),
        'quotes' => \App\Models\Quote::count(),
        'orders' => \App\Models\Order::count(),
        'pending_quotes' => \App\Models\Quote::where('status', 'pending')->count(),
        'pending_orders' => \App\Models\Order::where('status', 'pending')->count(),
        'recent_activity' => \App\Models\Quote::orderBy('id','desc')->take(5)->get(['id','title','updated_at']),
    ];
});
Route::middleware(['auth:sanctum', 'tenant'])->group(function () {

    Route::get("/tenant/me", [TenantDashboardController::class, "me"]);
    Route::put("/tenant/settings", [TenantDashboardController::class, "updateSettings"]);

    // Receipts
    Route::get("/tenant/receipts", [ReceiptController::class, "index"]);
    Route::post("/tenant/receipts/upload", [ReceiptController::class, "upload"]);

    // Tenant users (only tenant-admin)
    Route::middleware('tenant_admin')->group(function () {
        Route::get("/tenant/users", [TenantUserController::class, "index"]);
        Route::post("/tenant/users", [TenantUserController::class, "store"]);
        Route::delete("/tenant/users/{id}", [TenantUserController::class, "destroy"]);
    });
});
Route::middleware(['auth:sanctum', 'tenant'])->prefix('tenant')->group(function () {
    Route::get('/users/{id}/credentials', [TenantUserController::class, 'credentials']);
    Route::get('/users', [\App\Http\Controllers\Tenant\TenantUserController::class, 'index']);
    Route::post('/users', [\App\Http\Controllers\Tenant\TenantUserController::class, 'store']);
    Route::put('/users/{id}/permissions', [\App\Http\Controllers\Tenant\TenantUserController::class, 'updatePermissions']);
    Route::delete('/users/{id}', [\App\Http\Controllers\Tenant\TenantUserController::class, 'destroy']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/tenant/{tenantId}/dashboard', [TenantDashboardController::class, 'index']);
});
Route::middleware(["auth:sanctum","tenant"])->get(
    "/tenant/{id}/dashboard",
    [DashboardController::class, "index"]
);
