<?php

namespace App\Models;

use Database\Factories\PosPaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class PosPayment extends Model
{
    /** @use HasFactory<PosPaymentFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'pos_order_id',
        'payment_method',
        'amount',
        'reference_number',
        'card_last_four',
        'card_type',
        'payment_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function posOrder(): BelongsTo
    {
        return $this->belongsTo(PosOrder::class);
    }
}
