<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionSchedule extends Model
{
    protected $fillable = [
        'schedule_code',
        'order_id',
        'craftsman_id',
        'workstation',
        'scheduled_date',
        'start_time',
        'end_time',
        'allocated_hours',
        'stage_task',
        'status',
        'notes',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function craftsman()
    {
        return $this->belongsTo(Employee::class, 'craftsman_id');
    }
}
