<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'employee_code',
        'department',
        'specialty',
        'phone',
        'daily_capacity_hours',
        'hourly_rate',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
