<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'contract_id',
        'user_id',
        'title',
        'date',
        'currency',
        'status',
    ];

    public function contract()
    {
        return $this->belongsTo(Contact::class, 'contract_id');
    }

    public function address()
    {
        return $this->hasOne(OrderAddress::class);
    }

    public function conditions()
    {
        return $this->hasOne(OrderCondition::class);
    }

    public function settings()
    {
        return $this->hasOne(OrderSetting::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function texts()
    {
        return $this->hasOne(OrderText::class);
    }

    public function partialInvoices()
    {
        return $this->hasMany(OrderPartialInvoice::class);
    }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
