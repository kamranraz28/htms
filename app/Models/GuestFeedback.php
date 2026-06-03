<?php

namespace App\Models;

use Database\Factories\GuestFeedbackFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class GuestFeedback extends Model
{
    /** @use HasFactory<GuestFeedbackFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'guest_id',
        'reservation_id',
        'rating',
        'category',
        'subject',
        'message',
        'is_public',
        'is_resolved',
        'resolved_at',
        'resolved_by',
        'resolution_notes',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_public' => 'boolean',
            'is_resolved' => 'boolean',
            'resolved_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
}
