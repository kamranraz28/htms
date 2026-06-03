<?php

namespace App\Models;

use Database\Factories\RecipeIngredientFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class RecipeIngredient extends Model
{
    /** @use HasFactory<RecipeIngredientFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'recipe_id',
        'inventory_item_id',
        'quantity',
        'unit_of_measure',
        'wastage_percentage',
        'cost',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'wastage_percentage' => 'decimal:2',
            'cost' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }
}
