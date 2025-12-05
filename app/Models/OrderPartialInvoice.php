<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPartialInvoice extends Model
{
    protected $fillable = [
        'order_id',
        'mode',
        'numerator',
        'denominator',
        'value',
    ];
}
