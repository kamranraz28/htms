<?php

namespace App\Models;

use Database\Factories\LaundryItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\AuditableTrait;

class LaundryItem extends Model
{
    /** @use HasFactory<LaundryItemFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'property_id',
        'branch_id',
        'room_id',
        'guest_id',
        'item_type',
        'quantity',
        'service_type',
        'status',
        'total_charge',
        'received_at',
        'completed_at',
        'delivered_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'total_charge' => 'decimal:2',
            'received_at' => 'datetime',
            'completed_at' => 'datetime',
            'delivered_at' => 'datetime',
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

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }
}
