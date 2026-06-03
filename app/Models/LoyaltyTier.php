<?php

namespace App\Models;

use Database\Factories\LoyaltyTierFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class LoyaltyTier extends Model
{
    /** @use HasFactory<LoyaltyTierFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'name',
        'description',
        'min_points',
        'max_points',
        'points_multiplier',
        'discount_percentage',
        'benefits',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'min_points' => 'integer',
            'max_points' => 'integer',
            'points_multiplier' => 'decimal:2',
            'discount_percentage' => 'decimal:2',
            'benefits' => 'json',
            'is_active' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
