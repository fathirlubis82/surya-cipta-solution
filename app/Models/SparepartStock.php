<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparepartStock extends Model
{
    protected $fillable = [
        'sku',
        'part_name',
        'category',
        'stock_qty',
        'min_stock_threshold',
        'unit_cost',
        'unit_price',
    ];

    public function isLowStock(): bool
    {
        return $this->stock_qty <= $this->min_stock_threshold;
    }
}
