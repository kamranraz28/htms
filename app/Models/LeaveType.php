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
        'carry_forward',
        'carry_forward_days',
        'is_paid',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'days_per_year' => 'integer',
            'carry_forward' => 'boolean',
            'carry_forward_days' => 'integer',
            'is_paid' => 'boolean',
            'is_active' => 'boolean',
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
