<?php

namespace App\Models;

use Database\Factories\LoanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class Loan extends Model
{
    /** @use HasFactory<LoanFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'employee_id',
        'property_id',
        'loan_type',
        'loan_amount',
        'interest_rate',
        'total_payable',
        'emi_amount',
        'emi_count',
        'emi_paid',
        'loan_date',
        'start_date',
        'end_date',
        'purpose',
        'approved_by',
        'approved_at',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'loan_amount' => 'decimal:2',
            'interest_rate' => 'decimal:2',
            'total_payable' => 'decimal:2',
            'emi_amount' => 'decimal:2',
            'emi_count' => 'integer',
            'emi_paid' => 'integer',
            'loan_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
            'approved_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
