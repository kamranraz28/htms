<?php

namespace App\Models;

use Database\Factories\VatReturnFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class VatReturn extends Model
{
    /** @use HasFactory<VatReturnFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'property_id',
        'branch_id',
        'return_period_start',
        'return_period_end',
        'total_sales',
        'vat_collected',
        'vat_paid',
        'net_vat_due',
        'return_date',
        'submitted_at',
        'reference_number',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'return_period_start' => 'date',
            'return_period_end' => 'date',
            'total_sales' => 'decimal:2',
            'vat_collected' => 'decimal:2',
            'vat_paid' => 'decimal:2',
            'net_vat_due' => 'decimal:2',
            'return_date' => 'date',
            'submitted_at' => 'datetime',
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
}
