<?php

namespace App\Models;

use Database\Factories\GuestDocumentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class GuestDocument extends Model
{
    /** @use HasFactory<GuestDocumentFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'guest_id',
        'document_type',
        'document_number',
        'issue_date',
        'expiry_date',
        'issue_authority',
        'file_path',
        'notes',
        'is_verified',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'expiry_date' => 'date',
            'is_verified' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }
}
