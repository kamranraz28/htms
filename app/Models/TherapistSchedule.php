<?php

namespace App\Models;

use Database\Factories\TherapistScheduleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class TherapistSchedule extends Model
{
    /** @use HasFactory<TherapistScheduleFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'employee_id',
        'booking_id',
        'schedule_date',
        'start_time',
        'end_time',
        'service_type',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'schedule_date' => 'date',
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(RecreationBooking::class, 'booking_id');
    }
}
