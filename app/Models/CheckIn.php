<?php

namespace App\Models;

use Database\Factories\CheckInFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class CheckIn extends Model
{
    /** @use HasFactory<CheckInFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'reservation_id',
        'reservation_room_id',
        'room_id',
        'guest_id',
        'checked_in_at',
        'expected_check_out',
        'id_verified',
        'id_scan',
        'deposit_amount',
        'deposit_method',
        'adults',
        'children',
        'vehicle_info',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
            'expected_check_out' => 'datetime',
            'id_verified' => 'boolean',
            'deposit_amount' => 'decimal:2',
            'adults' => 'integer',
            'children' => 'integer',
            'vehicle_info' => 'json',
            'deleted_at' => 'datetime',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function reservationRoom(): BelongsTo
    {
        return $this->belongsTo(ReservationRoom::class);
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
