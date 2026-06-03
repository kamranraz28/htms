<?php

namespace App\Models;

use Database\Factories\AttendanceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class Attendance extends Model
{
    /** @use HasFactory<AttendanceFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'employee_id',
        'property_id',
        'attendance_date',
        'clock_in',
        'clock_out',
        'break_start',
        'break_end',
        'total_break_minutes',
        'total_hours',
        'overtime_hours',
        'attendance_type',
        'is_late',
        'is_early_departure',
        'late_minutes',
        'early_departure_minutes',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'clock_in' => 'datetime',
            'clock_out' => 'datetime',
            'break_start' => 'datetime',
            'break_end' => 'datetime',
            'total_break_minutes' => 'integer',
            'total_hours' => 'decimal:2',
            'overtime_hours' => 'decimal:2',
            'is_late' => 'boolean',
            'is_early_departure' => 'boolean',
            'late_minutes' => 'integer',
            'early_departure_minutes' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
