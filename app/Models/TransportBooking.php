<?php

namespace App\Models;

use Database\Factories\TransportBookingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class TransportBooking extends Model
{
    /** @use HasFactory<TransportBookingFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'guest_id',
        'reservation_id',
        'vehicle_id',
        'driver_id',
        'booking_reference',
        'pickup_location',
        'dropoff_location',
        'pickup_datetime',
        'dropoff_datetime',
        'trip_type',
        'no_of_passengers',
        'distance_km',
        'base_fare',
        'extra_charges',
        'total_amount',
        'payment_status',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'pickup_datetime' => 'datetime',
            'dropoff_datetime' => 'datetime',
            'no_of_passengers' => 'integer',
            'distance_km' => 'decimal:2',
            'base_fare' => 'decimal:2',
            'extra_charges' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}
