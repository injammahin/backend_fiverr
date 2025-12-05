<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderAddress extends Model
{
    protected $fillable = [
        'order_id',
        'invoice_address',
        'delivery_address',
        'use_invoice_as_delivery'
    ];
}
