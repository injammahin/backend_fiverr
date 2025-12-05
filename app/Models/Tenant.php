<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'company_name',
        'address',
        'country',
        'currency',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function employees()
    {
        return $this->belongsToMany(User::class, 'employee_tenant', 'tenant_id', 'employee_id');
    }
     public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }
}
