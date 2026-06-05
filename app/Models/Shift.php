<?php

namespace App\Models;

use Database\Factories\ShiftFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\AuditableTrait;

class Shift extends Model
{
    /** @use HasFactory<ShiftFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'property_id',
        'code',
        'name',
        'start_time',
        'end_time',
        'late_threshold_minutes',
        'early_exit_threshold_minutes',
        'is_night_shift',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'string',
            'end_time' => 'string',
            'late_threshold_minutes' => 'integer',
            'early_exit_threshold_minutes' => 'integer',
            'is_night_shift' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function shiftAssignments(): HasMany
    {
        return $this->hasMany(ShiftAssignment::class);
    }
}
