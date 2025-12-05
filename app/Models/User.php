<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

/**
 * @method string createToken(string $name, array $abilities = ['*'], \DateTimeInterface|null $expiresAt = null)
 */
class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'username',
        'company',
        'legal_form',
        'country',
        'currency',
        'vat_status',
        'email',
        'password',
        'password_plain', 
        'role',
        'tenant_id',
    ];

    public function tenantUsers()
    {
        return $this->hasMany(TenantUser::class);
    }

    // internal employees (assigned to multiple tenants)
// App\Models\User.php
    public function assignedTenants()
    {
        return $this->belongsToMany(
                \App\Models\Tenant::class,
                'employee_tenant',
                'employee_id',
                'tenant_id'
            )
            ->withPivot(['employee_id', 'tenant_id'])
            ->select(
                'tenants.id',
                'tenants.company_name as name',   // alias as `name` for frontend
                'tenants.address',
                'tenants.country',
                'tenants.currency'
            );
    }


    // external tenant user (belongs to 1 tenant)
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
    public function permissions()
{
    return $this->hasOne(\App\Models\TenantUserPermission::class);
}


}
