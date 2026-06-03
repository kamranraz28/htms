<?php

namespace App\Models;

use Database\Factories\EventResourceAllocationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class EventResourceAllocation extends Model
{
    /** @use HasFactory<EventResourceAllocationFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'event_booking_id',
        'event_resource_id',
        'quantity_allocated',
        'charge_amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity_allocated' => 'integer',
            'charge_amount' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function eventBooking(): BelongsTo
    {
        return $this->belongsTo(EventBooking::class);
    }

    public function eventResource(): BelongsTo
    {
        return $this->belongsTo(EventResource::class);
    }
}
