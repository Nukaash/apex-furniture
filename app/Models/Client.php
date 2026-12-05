<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'user_id',
        'client_code',
        'company_name',
        'industry',
        'contact_person',
        'phone',
        'alt_phone',
        'billing_address',
        'delivery_address',
        'tax_tin',
        'credit_limit',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
