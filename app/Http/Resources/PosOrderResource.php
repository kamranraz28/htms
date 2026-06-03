<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PosOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'outlet_id' => $this->outlet_id,
            'property_id' => $this->property_id,
            'table_id' => $this->table_id,
            'guest_id' => $this->guest_id,
            'reservation_id' => $this->reservation_id,
            'order_number' => $this->order_number,
            'order_type' => $this->order_type,
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->tax_amount,
            'discount_amount' => $this->discount_amount,
            'service_charge' => $this->service_charge,
            'total_amount' => $this->total_amount,
            'paid_amount' => $this->paid_amount,
            'balance_amount' => $this->balance_amount,
            'payment_status' => $this->payment_status,
            'order_status' => $this->order_status,
            'notes' => $this->notes,
            'outlet' => $this->whenLoaded('outlet', fn() => ['id' => $this->outlet->id, 'name' => $this->outlet->name]),
            'table' => $this->whenLoaded('table', fn() => ['id' => $this->table->id, 'table_number' => $this->table->table_number]),
            'guest' => new GuestResource($this->whenLoaded('guest')),
            'items' => $this->whenLoaded('posOrderItems', fn() => $this->posOrderItems->map(fn($item) => [
                'id' => $item->id,
                'menu_item_id' => $item->menu_item_id,
                'menu_item_name' => $item->menuItem?->name,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total' => $item->total,
                'notes' => $item->notes,
            ])),
            'payments' => $this->whenLoaded('posPayments'),
            'kots' => $this->whenLoaded('kots'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
