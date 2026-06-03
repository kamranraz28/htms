<?php

namespace App\Models;

use Database\Factories\BanquetHallFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class BanquetHall extends Model
{
    /** @use HasFactory<BanquetHallFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'branch_id',
        'code',
        'name',
        'description',
        'capacity',
        'banquet_capacity',
        'conference_capacity',
        'classroom_capacity',
        'u_shape_capacity',
        'cocktail_capacity',
        'floor',
        'size_sqft',
        'rental_price',
        'half_day_price',
        'full_day_price',
        'amenities',
        'photos',
        'is_active',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'banquet_capacity' => 'integer',
            'conference_capacity' => 'integer',
            'classroom_capacity' => 'integer',
            'u_shape_capacity' => 'integer',
            'cocktail_capacity' => 'integer',
            'size_sqft' => 'decimal:2',
            'rental_price' => 'decimal:2',
            'half_day_price' => 'decimal:2',
            'full_day_price' => 'decimal:2',
            'amenities' => 'json',
            'photos' => 'json',
            'is_active' => 'boolean',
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

    public function eventBookings(): HasMany
    {
        return $this->hasMany(EventBooking::class, 'hall_id');
    }
}
