<?php

namespace App\Models;

use Database\Factories\RecreationActivityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class RecreationActivity extends Model
{
    /** @use HasFactory<RecreationActivityFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'branch_id',
        'code',
        'name',
        'description',
        'activity_type',
        'duration_minutes',
        'capacity',
        'price',
        'age_restriction',
        'location',
        'requires_booking',
        'is_active',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'capacity' => 'integer',
            'price' => 'decimal:2',
            'age_restriction' => 'integer',
            'requires_booking' => 'boolean',
            'is_active' => 'boolean',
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

    public function bookings(): HasMany
    {
        return $this->hasMany(RecreationBooking::class, 'activity_id');
    }
}
