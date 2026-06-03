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
        'menu_category_id',
        'property_id',
        'code',
        'name',
        'description',
        'price',
        'cost',
        'tax_percentage',
        'is_taxable',
        'is_available',
        'is_featured',
        'allergen_info',
        'ingredients',
        'nutritional_info',
        'preparation_time',
        'image',
        'display_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'cost' => 'decimal:2',
            'tax_percentage' => 'decimal:2',
            'is_taxable' => 'boolean',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'allergen_info' => 'json',
            'ingredients' => 'json',
            'nutritional_info' => 'json',
            'preparation_time' => 'integer',
            'display_order' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function menuCategory(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class);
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
