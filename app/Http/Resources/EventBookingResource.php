<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventBookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_id' => $this->property_id,
            'hall_id' => $this->hall_id,
            'event_type_id' => $this->event_type_id,
            'guest_id' => $this->guest_id,
            'booking_reference' => $this->booking_reference,
            'event_name' => $this->event_name,
            'event_date' => $this->event_date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'setup_time' => $this->setup_time,
            'expected_guests' => $this->expected_guests,
            'confirmed_guests' => $this->confirmed_guests,
            'catering_required' => $this->catering_required,
            'total_amount' => $this->total_amount,
            'advance_amount' => $this->advance_amount,
            'balance_amount' => $this->balance_amount,
            'payment_status' => $this->payment_status,
            'booking_status' => $this->booking_status,
            'special_requests' => $this->special_requests,
            'notes' => $this->notes,
            'hall' => $this->whenLoaded('hall', fn() => ['id' => $this->hall->id, 'name' => $this->hall->name]),
            'event_type' => $this->whenLoaded('eventType', fn() => ['id' => $this->eventType->id, 'name' => $this->eventType->name]),
            'guest' => new GuestResource($this->whenLoaded('guest')),
            'resources' => $this->whenLoaded('resourceAllocations'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
