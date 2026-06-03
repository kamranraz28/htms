<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_id' => $this->property_id,
            'guest_id' => $this->guest_id,
            'reservation_id' => $this->reservation_id,
            'invoice_number' => $this->invoice_number,
            'invoice_date' => $this->invoice_date,
            'due_date' => $this->due_date,
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->tax_amount,
            'discount_amount' => $this->discount_amount,
            'total_amount' => $this->total_amount,
            'paid_amount' => $this->paid_amount,
            'balance_amount' => $this->balance_amount,
            'payment_status' => $this->payment_status,
            'invoice_type' => $this->invoice_type,
            'notes' => $this->notes,
            'status' => $this->status,
            'guest' => new GuestResource($this->whenLoaded('guest')),
            'reservation' => $this->whenLoaded('reservation', fn() => ['id' => $this->reservation->id, 'booking_reference' => $this->reservation->booking_reference]),
            'items' => $this->whenLoaded('invoiceItems', fn() => $this->invoiceItems->map(fn($item) => [
                'id' => $item->id,
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total' => $item->total,
            ])),
            'payments' => $this->whenLoaded('invoicePayments'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
