<?php

namespace App\Models;

use Database\Factories\MenuItemModifierFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class MenuItemModifier extends Model
{
    /** @use HasFactory<MenuItemModifierFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'menu_item_id',
        'name',
        'type',
        'price_adjustment',
        'is_default',
        'is_required',
        'max_selections',
        'display_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price_adjustment' => 'decimal:2',
            'is_default' => 'boolean',
            'is_required' => 'boolean',
            'max_selections' => 'integer',
            'display_order' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }
}
