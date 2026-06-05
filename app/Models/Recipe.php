<?php

namespace App\Models;

use Database\Factories\RecipeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class Recipe extends Model
{
    /** @use HasFactory<RecipeFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'menu_item_id',
        'property_id',
        'name',
        'description',
        'preparation_time',
        'cooking_time',
        'yield_qty',
        'yield_unit',
        'total_cost',
        'cost_per_unit',
        'selling_price',
        'food_cost_percentage',
        'instructions',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'preparation_time' => 'integer',
            'cooking_time' => 'integer',
            'yield_qty' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'cost_per_unit' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'food_cost_percentage' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function ingredients(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class);
    }
}
