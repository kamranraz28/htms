<?php

namespace App\Models;

use Database\Factories\PosOrderItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class PosOrderItem extends Model
{
    /** @use HasFactory<PosOrderItemFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'pos_order_id',
        'menu_item_id',
        'kot_id',
        'quantity',
        'unit_price',
        'total_price',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function posOrder(): BelongsTo
    {
        return $this->belongsTo(PosOrder::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function kot(): BelongsTo
    {
        return $this->belongsTo(KOT::class);
    }
}
