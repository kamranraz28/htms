<?php

namespace App\Models;

use Database\Factories\LinenItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\AuditableTrait;

class LinenItem extends Model
{
    /** @use HasFactory<LinenItemFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'property_id',
        'code',
        'name',
        'type',
        'quantity',
        'available',
        'damaged',
        'lost',
        'unit_cost',
        'replacement_cost',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'available' => 'integer',
            'damaged' => 'integer',
            'lost' => 'integer',
            'unit_cost' => 'decimal:2',
            'replacement_cost' => 'decimal:2',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function linenTransactions(): HasMany
    {
        return $this->hasMany(LinenTransaction::class);
    }
}
