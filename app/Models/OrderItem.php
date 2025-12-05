<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'description',
        'quantity',
        'unit',
        'account',
        'price',
        'discount',
        'tax_rate',
    ];
}
