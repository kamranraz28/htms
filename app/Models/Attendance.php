<?php

namespace App\Models;

use Database\Factories\AttendanceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\AuditableTrait;

class Attendance extends Model
{
    /** @use HasFactory<AttendanceFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'employee_id',
        'property_id',
        'date',
        'check_in',
        'check_out',
        'status',
        'hours_worked',
        'overtime_hours',
        'check_in_method',
        'check_out_method',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'check_in' => 'datetime',
            'check_out' => 'datetime',
            'hours_worked' => 'decimal:2',
            'overtime_hours' => 'decimal:2',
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
