<?php

namespace App\Models;

use Database\Factories\PurchaseRequisitionItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class PurchaseRequisitionItem extends Model
{
    /** @use HasFactory<PurchaseRequisitionItemFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'purchase_requisition_id',
        'inventory_item_id',
        'quantity_required',
        'quantity_approved',
        'estimated_unit_cost',
        'estimated_total_cost',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity_required' => 'decimal:2',
            'quantity_approved' => 'decimal:2',
            'estimated_unit_cost' => 'decimal:2',
            'estimated_total_cost' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function purchaseRequisition(): BelongsTo
    {
        return $this->belongsTo(PurchaseRequisition::class);
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }
}
