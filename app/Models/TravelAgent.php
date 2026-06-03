<?php

namespace App\Models;

use Database\Factories\TravelAgentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class TravelAgent extends Model
{
    /** @use HasFactory<TravelAgentFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'code',
        'name',
        'contact_person',
        'email',
        'phone',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country',
        'commission_percentage',
        'contract_start',
        'contract_end',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'commission_percentage' => 'decimal:2',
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
