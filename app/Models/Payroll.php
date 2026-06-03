<?php

namespace App\Models;

use Database\Factories\PayrollFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class Payroll extends Model
{
    /** @use HasFactory<PayrollFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'employee_id',
        'property_id',
        'pay_period_start',
        'pay_period_end',
        'basic_salary',
        'house_rent_allowance',
        'dearness_allowance',
        'travel_allowance',
        'medical_allowance',
        'special_allowance',
        'overtime_amount',
        'bonus',
        'commission',
        'other_earnings',
        'gross_earnings',
        'pf_deduction',
        'esi_deduction',
        'professional_tax',
        'income_tax',
        'loan_deduction',
        'other_deductions',
        'total_deductions',
        'net_pay',
        'payment_date',
        'payment_method',
        'reference_number',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'pay_period_start' => 'date',
            'pay_period_end' => 'date',
            'basic_salary' => 'decimal:2',
            'house_rent_allowance' => 'decimal:2',
            'dearness_allowance' => 'decimal:2',
            'travel_allowance' => 'decimal:2',
            'medical_allowance' => 'decimal:2',
            'special_allowance' => 'decimal:2',
            'overtime_amount' => 'decimal:2',
            'bonus' => 'decimal:2',
            'commission' => 'decimal:2',
            'other_earnings' => 'decimal:2',
            'gross_earnings' => 'decimal:2',
            'pf_deduction' => 'decimal:2',
            'esi_deduction' => 'decimal:2',
            'professional_tax' => 'decimal:2',
            'income_tax' => 'decimal:2',
            'loan_deduction' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'net_pay' => 'decimal:2',
            'payment_date' => 'date',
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
