<?php

namespace App\Models;

use Database\Factories\TableFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class Table extends Model
{
    /** @use HasFactory<TableFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $table = 'tables';

    protected $fillable = [
        'outlet_id',
        'table_number',
        'capacity',
        'is_smoking',
        'is_private',
        'minimum_spend',
        'floor',
        'section',
        'qr_code',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_smoking' => 'boolean',
            'is_private' => 'boolean',
            'minimum_spend' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function tableReservations(): HasMany
    {
        return $this->hasMany(TableReservation::class);
    }

    public function kots(): HasMany
    {
        return $this->hasMany(KOT::class);
    }

    public function posOrders(): HasMany
    {
        return $this->hasMany(PosOrder::class);
    }
}
