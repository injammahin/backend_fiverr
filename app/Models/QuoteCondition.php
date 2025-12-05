<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteCondition extends Model
{
    protected $fillable = [
        'quote_id',
        'payment_type',
        'payable_by',
        'service_period',
        'additional_text'
    ];
}
