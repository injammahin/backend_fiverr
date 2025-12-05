<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteSetting extends Model
{
    protected $fillable = [
        'quote_id',
        'template',
        'language',
        'quantity_decimals',
        'price_decimals',
        'show_tax',
        'contact_partner',
        'seller',
        'bank_account',
        'currency',
        'tax_type',
        'price_type'
    ];
}
