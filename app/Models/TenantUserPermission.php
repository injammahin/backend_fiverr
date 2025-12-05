<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantUserPermission extends Model
{
    protected $fillable = [
        'user_id',
        'can_upload_receipts',
        'can_approve_bookings'
    ];
}
