<?php

namespace App\Models;

use Database\Factories\EventBookingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class EventBooking extends Model
{
    /** @use HasFactory<EventBookingFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'branch_id',
        'hall_id',
        'event_type_id',
        'guest_id',
        'booking_reference',
        'event_name',
        'event_date',
        'start_time',
        'end_time',
        'setup_time',
        'expected_guests',
        'confirmed_guests',
        'catering_required',
        'catering_notes',
        'menu_selected',
        'total_amount',
        'advance_amount',
        'balance_amount',
        'payment_status',
        'booking_status',
        'special_requests',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'start_time' => 'datetime:H:i',
            'end_time' => 'datetime:H:i',
            'setup_time' => 'datetime:H:i',
            'expected_guests' => 'integer',
            'confirmed_guests' => 'integer',
            'catering_required' => 'boolean',
            'menu_selected' => 'json',
            'total_amount' => 'decimal:2',
            'advance_amount' => 'decimal:2',
            'balance_amount' => 'decimal:2',
            'special_requests' => 'json',
            'deleted_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function hall(): BelongsTo
    {
        return $this->belongsTo(BanquetHall::class, 'hall_id');
    }

    public function eventType(): BelongsTo
    {
        return $this->belongsTo(EventType::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function resourceAllocations(): HasMany
    {
        return $this->hasMany(EventResourceAllocation::class);
    }
}
