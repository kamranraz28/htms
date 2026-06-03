<?php

namespace App\Models;

use Database\Factories\KOTItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class KOTItem extends Model
{
    /** @use HasFactory<KOTItemFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'kot_id',
        'menu_item_id',
        'quantity',
        'unit_price',
        'total_price',
        'special_instructions',
        'status',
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

    public function kot(): BelongsTo
    {
        return $this->belongsTo(KOT::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }
}
