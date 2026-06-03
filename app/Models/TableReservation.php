<?php

namespace App\Models;

use Database\Factories\TableReservationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class TableReservation extends Model
{
    /** @use HasFactory<TableReservationFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'outlet_id',
        'table_id',
        'guest_id',
        'reservation_date',
        'reservation_time',
        'no_of_guests',
        'special_requests',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'reservation_time' => 'datetime:H:i',
            'no_of_guests' => 'integer',
            'special_requests' => 'json',
            'deleted_at' => 'datetime',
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
}
