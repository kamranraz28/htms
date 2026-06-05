<?php

namespace App\Models;

use Database\Factories\LoanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\AuditableTrait;

class Loan extends Model
{
    /** @use HasFactory<LoanFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'employee_id',
        'property_id',
        'loan_type',
        'amount',
        'interest_rate',
        'total_installments',
        'paid_installments',
        'installment_amount',
        'start_date',
        'end_date',
        'purpose',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'interest_rate' => 'decimal:2',
            'total_installments' => 'integer',
            'paid_installments' => 'integer',
            'installment_amount' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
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
