<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'client_id',
        'category_id',
        'sales_manager_id',
        'designer_id',
        'craftsman_id',
        'project_title',
        'dimensions',
        'finish_type',
        'specifications',
        'blueprint_path',
        'revision_number',
        'revision_notes',
        'quantity',
        'estimated_hours',
        'unit_price',
        'total_amount',
        'order_date',
        'delivery_deadline',
        'priority',
        'status',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function salesManager()
    {
        return $this->belongsTo(Employee::class, 'sales_manager_id');
    }

    public function designer()
    {
        return $this->belongsTo(Employee::class, 'designer_id');
    }

    public function craftsman()
    {
        return $this->belongsTo(Employee::class, 'craftsman_id');
    }
}
