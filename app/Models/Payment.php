<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'payment_code',
        'booking_id',
        'estimated_cost',
        'down_payment',
        'remaining_amount',
        'payment_status',
        'due_date',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public const STATUS_LABELS = [
        'unpaid' => 'Belum Bayar',
        'dp' => 'DP',
        'tempo' => 'Tempo',
        'paid' => 'Lunas',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(ServiceBooking::class, 'booking_id');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->payment_status] ?? ucfirst($this->payment_status);
    }

    public static function formatRupiah(int|float|null $amount): string
    {
        return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}
