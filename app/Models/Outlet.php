<?php

namespace App\Models;

use Database\Factories\OutletFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class Outlet extends Model
{
    /** @use HasFactory<OutletFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'branch_id',
        'code',
        'name',
        'description',
        'outlet_type',
        'capacity',
        'opening_time',
        'closing_time',
        'serves_breakfast',
        'serves_lunch',
        'serves_dinner',
        'floor',
        'location',
        'is_active',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'opening_time' => 'datetime:H:i',
            'closing_time' => 'datetime:H:i',
            'serves_breakfast' => 'boolean',
            'serves_lunch' => 'boolean',
            'serves_dinner' => 'boolean',
            'is_active' => 'boolean',
            'settings' => 'json',
            'deleted_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function tables(): HasMany
    {
        return $this->hasMany(Table::class);
    }

    public function menuCategories(): HasMany
    {
        return $this->hasMany(MenuCategory::class);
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
