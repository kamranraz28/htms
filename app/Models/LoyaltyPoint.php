<?php

namespace App\Models;

use Database\Factories\LoyaltyPointFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class LoyaltyPoint extends Model
{
    /** @use HasFactory<LoyaltyPointFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'guest_id',
        'property_id',
        'points',
        'transaction_type',
        'description',
        'reference_type',
        'reference_id',
        'expiry_date',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'integer',
            'expiry_date' => 'date',
            'deleted_at' => 'datetime',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
