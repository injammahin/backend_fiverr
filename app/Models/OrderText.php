<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderText extends Model
{
    protected $fillable = [
        'order_id',
        'title',
        'reference',
        'header',
        'footer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
