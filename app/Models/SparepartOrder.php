<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SparepartOrder extends Model
{
    protected $fillable = [
        'po_code',
        'booking_id',
        'part_name',
        'supplier',
        'quantity',
        'purchase_price',
        'selling_price',
        'status',
        'estimated_arrival',
    ];

    protected function casts(): array
    {
        return [
            'estimated_arrival' => 'date',
        ];
    }

    public const STATUS_LABELS = [
        'ordered' => 'Dipesan ke Supplier',
        'in_transit' => 'Dalam Pengiriman',
        'arrived' => 'Siap Dipasang',
        'installed' => 'Terpasang',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(ServiceBooking::class, 'booking_id');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }
}
