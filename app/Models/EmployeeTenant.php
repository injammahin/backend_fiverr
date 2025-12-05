<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTenant extends Model
{
    protected $table = 'employee_tenant';

    protected $fillable = [
        'employee_id',
        'tenant_id'
    ];
}
