<?php

namespace App\Models;

use Database\Factories\ReservationRoomFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class ReservationRoom extends Model
{
    /** @use HasFactory<ReservationRoomFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'reservation_id',
        'room_id',
        'room_type_id',
        'rate_plan_id',
        'check_in_date',
        'check_out_date',
        'adults',
        'children',
        'room_rate',
        'discount',
        'tax',
        'total',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'check_in_date' => 'datetime',
            'check_out_date' => 'datetime',
            'adults' => 'integer',
            'children' => 'integer',
            'room_rate' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function ratePlan(): BelongsTo
    {
        return $this->belongsTo(RatePlan::class);
    }

    public function reservationGuests(): HasMany
    {
        return $this->hasMany(ReservationGuest::class);
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(CheckIn::class);
    }

    public function checkOuts(): HasMany
    {
        return $this->hasMany(CheckOut::class);
    }
}
