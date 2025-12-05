<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderSetting extends Model
{
    protected $fillable = [
        'order_id',
        'template',
        'language',
        'decimals_quantity',
        'decimals_price',
        'show_tax',
        'contact_partner',
        'seller',
        'bank_account',
        'currency',
        'taxable',
        'price_type'
    ];
}
