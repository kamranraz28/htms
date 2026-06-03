<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_id' => $this->property_id,
            'guest_id' => $this->guest_id,
            'rate_plan_id' => $this->rate_plan_id,
            'booking_reference' => $this->booking_reference,
            'booking_channel' => $this->booking_channel,
            'source' => $this->source,
            'check_in_date' => $this->check_in_date,
            'check_out_date' => $this->check_out_date,
            'no_of_adults' => $this->no_of_adults,
            'no_of_children' => $this->no_of_children,
            'no_of_rooms' => $this->no_of_rooms,
            'total_night' => $this->total_night,
            'room_charge' => $this->room_charge,
            'extra_charges' => $this->extra_charges,
            'discount_amount' => $this->discount_amount,
            'tax_amount' => $this->tax_amount,
            'total_amount' => $this->total_amount,
            'paid_amount' => $this->paid_amount,
            'balance_amount' => $this->balance_amount,
            'payment_status' => $this->payment_status,
            'booking_status' => $this->booking_status,
            'notes' => $this->notes,
            'special_requests' => $this->special_requests,
            'guest' => new GuestResource($this->whenLoaded('guest')),
            'rate_plan' => $this->whenLoaded('ratePlan'),
            'rooms' => ReservationRoomResource::collection($this->whenLoaded('reservationRooms')),
            'invoices' => InvoiceResource::collection($this->whenLoaded('invoices')),
            'check_ins' => $this->whenLoaded('checkIns'),
            'check_outs' => $this->whenLoaded('checkOuts'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
