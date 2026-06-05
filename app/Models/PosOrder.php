<?php

namespace App\Models;

use Database\Factories\PosOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class PosOrder extends Model
{
    /** @use HasFactory<PosOrderFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'outlet_id',
        'property_id',
        'branch_id',
        'table_id',
        'guest_id',
        'reservation_id',
        'order_number',
        'customer_name',
        'order_type',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'service_charge',
        'grand_total',
        'paid_amount',
        'change_amount',
        'payment_status',
        'notes',
    ];

    protected $appends = ['status'];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'service_charge' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function getStatusAttribute(): string
    {
        return $this->payment_status ?? 'pending';
    }

    public function getTotalAmountAttribute()
    {
        return $this->grand_total;
    }

    public function setTotalAmountAttribute($value)
    {
        $this->grand_total = $value;
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function posOrderItems(): HasMany
    {
        return $this->hasMany(PosOrderItem::class);
    }

    public function posPayments(): HasMany
    {
        return $this->hasMany(PosPayment::class);
    }
}
