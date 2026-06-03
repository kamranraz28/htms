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
        'serving_size',
        'yield_quantity',
        'yield_unit',
        'instructions',
        'cost_per_serving',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preparation_time' => 'integer',
            'cooking_time' => 'integer',
            'serving_size' => 'integer',
            'yield_quantity' => 'decimal:2',
            'instructions' => 'json',
            'cost_per_serving' => 'decimal:2',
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
