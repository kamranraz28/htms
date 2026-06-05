<?php

namespace App\Models;

use Database\Factories\MenuItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class MenuItem extends Model
{
    /** @use HasFactory<MenuItemFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'outlet_id',
        'category_id',
        'property_id',
        'name',
        'description',
        'short_description',
        'price',
        'cost_price',
        'tax_type',
        'tax_percentage',
        'vat_percentage',
        'discount_percentage',
        'preparation_time',
        'image',
        'ingredients',
        'is_vegetarian',
        'is_vegan',
        'is_spicy',
        'is_signature',
        'is_available',
        'sort_order',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'tax_percentage' => 'decimal:2',
            'vat_percentage' => 'decimal:2',
            'discount_percentage' => 'decimal:2',
            'preparation_time' => 'integer',
            'sort_order' => 'integer',
            'is_vegetarian' => 'boolean',
            'is_vegan' => 'boolean',
            'is_spicy' => 'boolean',
            'is_signature' => 'boolean',
            'is_available' => 'boolean',
            'ingredients' => 'json',
            'images' => 'json',
            'allergens' => 'json',
            'deleted_at' => 'datetime',
        ];
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function menuCategory(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'category_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function modifiers(): HasMany
    {
        return $this->hasMany(MenuItemModifier::class);
    }

    public function kotItems(): HasMany
    {
        return $this->hasMany(KOTItem::class);
    }

    public function posOrderItems(): HasMany
    {
        return $this->hasMany(PosOrderItem::class);
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }
}
