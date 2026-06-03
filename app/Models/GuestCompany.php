<?php

namespace App\Models;

use Database\Factories\GuestCompanyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class GuestCompany extends Model
{
    /** @use HasFactory<GuestCompanyFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'name',
        'registration_number',
        'tax_number',
        'contact_person',
        'email',
        'phone',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country',
        'credit_limit',
        'payment_terms',
        'discount_percentage',
        'contract_start',
        'contract_end',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'credit_limit' => 'decimal:2',
            'discount_percentage' => 'decimal:2',
            'contract_start' => 'date',
            'contract_end' => 'date',
            'deleted_at' => 'datetime',
        ];
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }
}
