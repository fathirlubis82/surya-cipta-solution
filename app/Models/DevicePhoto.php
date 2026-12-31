<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DevicePhoto extends Model
{
    protected $fillable = [
        'booking_id',
        'photo_path',
        'caption',
        'captured_at',
    ];

    protected function casts(): array
    {
        return [
            'captured_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(ServiceBooking::class, 'booking_id');
    }

    public function publicUrl(): string
    {
        if (str_starts_with($this->photo_path, 'assets/') || str_starts_with($this->photo_path, '/')) {
            return asset($this->photo_path);
        }

        return asset('storage/' . ltrim($this->photo_path, '/'));
    }
}
