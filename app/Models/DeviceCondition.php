<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceCondition extends Model
{
    protected $fillable = [
        'booking_id',
        'brand',
        'model',
        'checklist_casing',
        'checklist_power_cable',
        'checklist_buttons_panel',
        'checklist_accessories',
        'initial_notes',
    ];

    protected function casts(): array
    {
        return [
            'checklist_casing' => 'boolean',
            'checklist_power_cable' => 'boolean',
            'checklist_buttons_panel' => 'boolean',
            'checklist_accessories' => 'boolean',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(ServiceBooking::class, 'booking_id');
    }
}
