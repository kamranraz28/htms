<?php

namespace App\Models;

use Database\Factories\RoomMaintenanceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class RoomMaintenance extends Model
{
    /** @use HasFactory<RoomMaintenanceFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'room_id',
        'property_id',
        'issue_type',
        'description',
        'priority',
        'reported_by',
        'assigned_to',
        'scheduled_date',
        'completed_date',
        'cost',
        'vendor_name',
        'vendor_phone',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'datetime',
            'completed_date' => 'datetime',
            'cost' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
