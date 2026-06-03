<?php

namespace App\Models;

use Database\Factories\RoomTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class RoomType extends Model
{
    /** @use HasFactory<RoomTypeFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'branch_id',
        'room_category_id',
        'code',
        'name',
        'description',
        'max_adults',
        'max_children',
        'max_occupancy',
        'size_sqft',
        'bed_configuration',
        'amenities',
        'photos',
        'base_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'max_adults' => 'integer',
            'max_children' => 'integer',
            'max_occupancy' => 'integer',
            'size_sqft' => 'decimal:2',
            'amenities' => 'json',
            'photos' => 'json',
            'base_price' => 'decimal:2',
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

    public function roomCategory(): BelongsTo
    {
        return $this->belongsTo(RoomCategory::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function roomPrices(): HasMany
    {
        return $this->hasMany(RoomPrice::class);
    }
}
