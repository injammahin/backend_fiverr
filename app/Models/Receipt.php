<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $fillable = [
        'tenant_id', 'uploaded_by', 'file_path', 'status'
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
