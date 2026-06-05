<?php

namespace App\Models;

use Database\Factories\PayrollFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\AuditableTrait;

class Payroll extends Model
{
    /** @use HasFactory<PayrollFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'employee_id',
        'property_id',
        'month',
        'year',
        'basic_salary',
        'house_rent',
        'medical_allowance',
        'conveyance_allowance',
        'special_allowance',
        'other_allowance',
        'gross_salary',
        'total_days',
        'working_days',
        'present_days',
        'absent_days',
        'late_days',
        'overtime_hours',
        'overtime_rate',
        'overtime_amount',
        'deductions',
        'loans',
        'additions',
        'net_salary',
        'status',
        'payment_date',
        'payment_method',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2',
            'house_rent' => 'decimal:2',
            'medical_allowance' => 'decimal:2',
            'conveyance_allowance' => 'decimal:2',
            'special_allowance' => 'decimal:2',
            'other_allowance' => 'decimal:2',
            'gross_salary' => 'decimal:2',
            'overtime_hours' => 'decimal:2',
            'overtime_rate' => 'decimal:2',
            'overtime_amount' => 'decimal:2',
            'deductions' => 'json',
            'loans' => 'json',
            'additions' => 'json',
            'net_salary' => 'decimal:2',
            'total_days' => 'integer',
            'working_days' => 'integer',
            'present_days' => 'integer',
            'absent_days' => 'integer',
            'late_days' => 'integer',
            'payment_date' => 'date',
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
