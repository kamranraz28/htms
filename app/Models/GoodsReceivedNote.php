<?php

namespace App\Models;

use Database\Factories\GoodsReceivedNoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class GoodsReceivedNote extends Model
{
    /** @use HasFactory<GoodsReceivedNoteFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'purchase_order_id',
        'property_id',
        'branch_id',
        'grn_number',
        'received_date',
        'delivery_note_number',
        'invoice_number',
        'received_by',
        'inspected_by',
        'total_items',
        'total_quantity',
        'total_amount',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'received_date' => 'datetime',
            'total_items' => 'integer',
            'total_quantity' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(GrnItem::class);
    }
}
