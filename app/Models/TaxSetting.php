<?php

namespace App\Models;

use Database\Factories\TaxSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\AuditableTrait;

class TaxSetting extends Model
{
    /** @use HasFactory<TaxSettingFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'property_id',
        'name',
        'code',
        'rate',
        'type',
        'is_compound',
        'is_recoverable',
        'applicable_on',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rate' => 'decimal:2',
            'is_compound' => 'boolean',
            'is_recoverable' => 'boolean',
            'applicable_on' => 'json',
            'is_active' => 'boolean',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
