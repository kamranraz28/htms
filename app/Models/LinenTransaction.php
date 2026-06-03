<?php

namespace App\Models;

use Database\Factories\LinenTransactionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\AuditableTrait;

class LinenTransaction extends Model
{
    /** @use HasFactory<LinenTransactionFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'linen_item_id',
        'room_id',
        'transaction_type',
        'quantity',
        'transaction_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'transaction_date' => 'datetime',
            
        ];
    }

    public function linenItem(): BelongsTo
    {
        return $this->belongsTo(LinenItem::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
