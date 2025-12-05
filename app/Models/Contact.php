<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',       // ⭐ REQUIRED
        'contact_no', 'type',

        'opening_formula', 'title', 'first_name', 'last_name',

        'business_name', 'business_addition',

        'street', 'house_no', 'address_addition', 'postcode', 'city', 'country',

        'partner', 'owner', 'correspondence_type', 'language', 'remarks',
        'category', 'sector',

        'employees', 'commercial_reg', 'vat_no',
        'vat_ident', 'greeting', 'birth_date',

        'email', 'email2', 'phone', 'phone2', 'mobile',
        'fax', 'website', 'skype', "archived",

        'user_id',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
