<?php

namespace App\Models;

use Database\Factories\RatePlanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class RatePlan extends Model
{
    /** @use HasFactory<RatePlanFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'code',
        'name',
        'description',
        'rate_type',
        'base_price',
        'weekend_price',
        'holiday_price',
        'extra_adult_price',
        'extra_child_price',
        'cancellation_policy',
        'min_nights',
        'max_nights',
        'is_refundable',
        'is_commissionable',
        'commission_percentage',
        'restrictions',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'weekend_price' => 'decimal:2',
            'holiday_price' => 'decimal:2',
            'extra_adult_price' => 'decimal:2',
            'extra_child_price' => 'decimal:2',
            'min_nights' => 'integer',
            'max_nights' => 'integer',
            'is_refundable' => 'boolean',
            'is_commissionable' => 'boolean',
            'commission_percentage' => 'decimal:2',
            'restrictions' => 'json',
            'deleted_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function reservationRooms(): HasMany
    {
        return $this->hasMany(ReservationRoom::class);
    }
}
