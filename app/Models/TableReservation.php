<?php

namespace App\Models;

use Database\Factories\TableReservationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\AuditableTrait;

class TableReservation extends Model
{
    /** @use HasFactory<TableReservationFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'outlet_id',
        'table_id',
        'guest_id',
        'reservation_date',
        'reservation_time',
        'duration',
        'guests_count',
        'status',
        'special_requests',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date:Y-m-d',
            'reservation_time' => 'string',
            'guests_count' => 'integer',
            'duration' => 'integer',
        ];
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function getGuestNameAttribute(): string
    {
        if ($this->guest) {
            return trim($this->guest->first_name . ' ' . $this->guest->last_name);
        }
        return $this->attributes['guest_name'] ?? '';
    }
}
