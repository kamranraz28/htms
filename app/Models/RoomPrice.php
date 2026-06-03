<?php

namespace App\Models;

use Database\Factories\RoomPriceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class RoomPrice extends Model
{
    /** @use HasFactory<RoomPriceFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'room_type_id',
        'property_id',
        'date_from',
        'date_to',
        'day_of_week',
        'price',
        'currency',
        'is_holiday',
        'is_special_event',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_from' => 'date',
            'date_to' => 'date',
            'day_of_week' => 'integer',
            'price' => 'decimal:2',
            'is_holiday' => 'boolean',
            'is_special_event' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
