<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderCondition extends Model
{
    protected $fillable = [
        'order_id',
        'payment_type',
        'date',
        'payable_by',
        'service_period',
        'additional_text',
    ];
}
