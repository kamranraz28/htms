<?php

namespace App\Models;

use Database\Factories\HousekeepingTaskFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\AuditableTrait;

class HousekeepingTask extends Model
{
    /** @use HasFactory<HousekeepingTaskFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'property_id',
        'branch_id',
        'room_id',
        'assigned_to',
        'task_type',
        'priority',
        'status',
        'description',
        'scheduled_date',
        'scheduled_time',
        'started_at',
        'completed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'scheduled_time' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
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

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
