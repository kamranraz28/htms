<?php

namespace App\Models;

use Database\Factories\KOTFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\AuditableTrait;

class KOT extends Model
{
    /** @use HasFactory<KOTFactory> */
    use HasFactory, AuditableTrait;

    protected $table = 'kot';

    protected $fillable = [
        'outlet_id',
        'table_id',
        'reservation_id',
        'kot_number',
        'order_type',
        'priority',
        'notes',
        'status',
        'prepared_by',
        'served_by',
        'ordered_at',
        'prepared_at',
        'served_at',
    ];

    protected function casts(): array
    {
        return [
            'ordered_at' => 'datetime',
            'prepared_at' => 'datetime',
            'served_at' => 'datetime',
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

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function posOrder(): BelongsTo
    {
        return $this->belongsTo(PosOrder::class);
    }

    public function kotItems(): HasMany
    {
        return $this->hasMany(KOTItem::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(KOTItem::class);
    }

    public function getOrderNumberAttribute()
    {
        return $this->kot_number;
    }

    public function setOrderNumberAttribute($value)
    {
        $this->kot_number = $value;
    }
}
