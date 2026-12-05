<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'default_lead_days',
        'base_price',
        'is_active',
    ];
}
