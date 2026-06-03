<?php

namespace App\Models;

use Database\Factories\HousekeepingInspectionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class HousekeepingInspection extends Model
{
    /** @use HasFactory<HousekeepingInspectionFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'room_id',
        'inspected_by',
        'inspection_date',
        'cleanliness_score',
        'maintenance_score',
        'overall_score',
        'remarks',
        'is_passed',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'inspection_date' => 'datetime',
            'cleanliness_score' => 'integer',
            'maintenance_score' => 'integer',
            'overall_score' => 'integer',
            'is_passed' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
