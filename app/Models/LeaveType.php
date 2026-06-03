<?php

namespace App\Models;

use Database\Factories\LeaveTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class LeaveType extends Model
{
    /** @use HasFactory<LeaveTypeFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'code',
        'name',
        'description',
        'days_per_year',
        'is_carry_forward',
        'carry_forward_limit',
        'is_paid',
        'requires_approval',
        'min_days_notice',
        'max_consecutive_days',
        'gender_restriction',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'days_per_year' => 'integer',
            'is_carry_forward' => 'boolean',
            'carry_forward_limit' => 'integer',
            'is_paid' => 'boolean',
            'requires_approval' => 'boolean',
            'min_days_notice' => 'integer',
            'max_consecutive_days' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }
}
