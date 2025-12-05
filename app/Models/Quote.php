<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = [
        'contract_id',
        'user_id',
        'title',
        'currency',
        'date',
    ];

    public function items()
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function address()
    {
        return $this->hasOne(QuoteAddress::class);
    }

    public function conditions()
    {
        return $this->hasOne(QuoteCondition::class);
    }

    public function settings()
    {
        return $this->hasOne(QuoteSetting::class);
    }

    public function contract()
    {
        return $this->belongsTo(Contact::class);
    }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
