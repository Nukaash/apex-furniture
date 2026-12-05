<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'material_type',
        'unit',
        'quantity_in_stock',
        'reserved_quantity',
        'reorder_level',
        'unit_cost',
        'supplier_name',
    ];

    public function getAvailableStockAttribute(): float
    {
        return max(0, (float) $this->quantity_in_stock - (float) $this->reserved_quantity);
    }
}
