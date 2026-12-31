<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ServiceBooking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'service_category_id',
        'customer_name',
        'whatsapp',
        'device_brand',
        'device_model',
        'complaint',
        'service_method',
        'pickup_address',
        'scheduled_date',
        'scheduled_slot',
        'status',
        'technician_notes',
        'warranty_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'warranty_expires_at' => 'date',
        ];
    }

    public const STATUS_META = [
        'received' => [
            'step' => 1,
            'label' => 'Diterima',
            'badge_bg' => '#eff6ff',
            'badge_text' => '#1d4ed8',
            'description' => 'Unit telah diterima workshop / kurir.',
        ],
        'inspected' => [
            'step' => 2,
            'label' => 'Diperiksa',
            'badge_bg' => '#f3e8ff',
            'badge_text' => '#7e22ce',
            'description' => 'Unit sedang dicek oleh teknisi.',
        ],
        'waiting_part' => [
            'step' => 3,
            'label' => 'Menunggu Sparepart',
            'badge_bg' => '#fef3c7',
            'badge_text' => '#b45309',
            'description' => 'Menunggu kedatangan komponen PO.',
        ],
        'completed' => [
            'step' => 4,
            'label' => 'Selesai',
            'badge_bg' => '#dcfce7',
            'badge_text' => '#15803d',
            'description' => 'Unit selesai diperbaiki & lulus uji.',
        ],
        'delivered' => [
            'step' => 5,
            'label' => 'Diantar',
            'badge_bg' => '#ccfbf1',
            'badge_text' => '#0f766e',
            'description' => 'Unit sedang diantar ke pelanggan.',
        ],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function condition(): HasOne
    {
        return $this->hasOne(DeviceCondition::class, 'booking_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(DevicePhoto::class, 'booking_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'booking_id');
    }

    public function sparepartOrders(): HasMany
    {
        return $this->hasMany(SparepartOrder::class, 'booking_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(BookingStatusLog::class, 'booking_id')->orderByDesc('logged_at')->orderByDesc('id');
    }

    public function statusLabel(): string
    {
        return self::STATUS_META[$this->status]['label'] ?? ucfirst($this->status);
    }

    public function statusStep(): int
    {
        return self::STATUS_META[$this->status]['step'] ?? 1;
    }

    public function methodLabel(): string
    {
        return $this->service_method === 'pickup' ? 'Antar-Jemput Kurir' : 'Antar Langsung ke Workshop';
    }

    public function shortMethodLabel(): string
    {
        return $this->service_method === 'pickup' ? 'Antar-Jemput' : 'Antar Langsung';
    }

    public function deviceFullName(): string
    {
        $cat = trim($this->category?->name ?? 'Perangkat');
        $catLower = mb_strtolower($cat);

        $parts = collect([$this->device_brand, $this->device_model])
            ->filter(fn ($v) => filled($v))
            ->map(fn ($v) => trim((string) $v))
            ->reject(fn ($v) => mb_strtolower($v) === $catLower)
            ->unique(fn ($v) => mb_strtolower($v))
            ->values();

        return $parts->isNotEmpty() ? "{$cat} {$parts->implode(' ')}" : $cat;
    }
}
