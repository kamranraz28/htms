<?php

namespace App\Models;

use Database\Factories\NightAuditFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class NightAudit extends Model
{
    /** @use HasFactory<NightAuditFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'branch_id',
        'audit_date',
        'started_at',
        'completed_at',
        'total_rooms',
        'occupied_rooms',
        'vacant_rooms',
        'out_of_order_rooms',
        'house_use_rooms',
        'expected_arrivals',
        'actual_arrivals',
        'expected_departures',
        'actual_departures',
        'walk_ins',
        'no_shows',
        'extensions',
        'day_use_rooms',
        'room_revenue',
        'food_revenue',
        'other_revenue',
        'total_revenue',
        'tax_collected',
        'discounts_given',
        'occupancy_percentage',
        'adr',
        'revpar',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'audit_date' => 'date',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'total_rooms' => 'integer',
            'occupied_rooms' => 'integer',
            'vacant_rooms' => 'integer',
            'out_of_order_rooms' => 'integer',
            'house_use_rooms' => 'integer',
            'expected_arrivals' => 'integer',
            'actual_arrivals' => 'integer',
            'expected_departures' => 'integer',
            'actual_departures' => 'integer',
            'walk_ins' => 'integer',
            'no_shows' => 'integer',
            'extensions' => 'integer',
            'day_use_rooms' => 'integer',
            'room_revenue' => 'decimal:2',
            'food_revenue' => 'decimal:2',
            'other_revenue' => 'decimal:2',
            'total_revenue' => 'decimal:2',
            'tax_collected' => 'decimal:2',
            'discounts_given' => 'decimal:2',
            'occupancy_percentage' => 'decimal:2',
            'adr' => 'decimal:2',
            'revpar' => 'decimal:2',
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
}
