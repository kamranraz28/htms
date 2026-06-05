<?php

namespace App\Models;

use Database\Factories\PosPaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\AuditableTrait;

class PosPayment extends Model
{
    /** @use HasFactory<PosPaymentFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'pos_order_id',
        'payment_method',
        'payment_reference',
        'amount',
        'card_last_four',
        'transaction_id',
        'payment_date',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'datetime',
        ];
    }

    public function posOrder(): BelongsTo
    {
        return $this->belongsTo(PosOrder::class);
    }
}
