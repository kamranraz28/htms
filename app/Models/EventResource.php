<?php

namespace App\Models;

use Database\Factories\EventResourceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class EventResource extends Model
{
    /** @use HasFactory<EventResourceFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'code',
        'name',
        'description',
        'resource_type',
        'quantity_available',
        'unit_price',
        'is_chargeable',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity_available' => 'integer',
            'unit_price' => 'decimal:2',
            'is_chargeable' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(EventResourceAllocation::class);
    }
}
