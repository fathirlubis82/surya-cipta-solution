<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCategory extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'icon_name',
        'short_description',
        'symptoms',
        'min_price',
        'max_price',
        'warranty_max_months',
        'warranty_label',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'symptoms' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(ServiceBooking::class);
    }

    public function formattedShortRange(): string
    {
        return 'Rp ' . intval($this->min_price / 1000) . 'rb – ' . intval($this->max_price / 1000) . 'rb';
    }

    public function formattedFullRange(): string
    {
        return 'Rp ' . number_format($this->min_price, 0, ',', '.') . ' – Rp ' . number_format($this->max_price, 0, ',', '.');
    }
}
