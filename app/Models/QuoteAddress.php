<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteAddress extends Model
{
    protected $fillable = [
        'quote_id',
        'invoice_address',
        'delivery_address',
        'use_invoice_as_delivery'
    ];
}
