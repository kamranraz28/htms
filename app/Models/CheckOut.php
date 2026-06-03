<?php

namespace App\Models;

use Database\Factories\CheckOutFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class CheckOut extends Model
{
    /** @use HasFactory<CheckOutFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'reservation_id',
        'reservation_room_id',
        'room_id',
        'guest_id',
        'checked_out_at',
        'early_checkout',
        'late_checkout',
        'late_checkout_fee',
        'extra_charges',
        'damage_charges',
        'total_due',
        'total_paid',
        'refund_amount',
        'payment_settled',
        'feedback',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'checked_out_at' => 'datetime',
            'early_checkout' => 'boolean',
            'late_checkout' => 'boolean',
            'late_checkout_fee' => 'decimal:2',
            'extra_charges' => 'decimal:2',
            'damage_charges' => 'decimal:2',
            'total_due' => 'decimal:2',
            'total_paid' => 'decimal:2',
            'refund_amount' => 'decimal:2',
            'payment_settled' => 'boolean',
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
