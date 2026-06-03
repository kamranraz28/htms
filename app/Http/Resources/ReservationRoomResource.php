<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationRoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reservation_id' => $this->reservation_id,
            'room_id' => $this->room_id,
            'rate_plan_id' => $this->rate_plan_id,
            'guest_id' => $this->guest_id,
            'adults' => $this->adults,
            'children' => $this->children,
            'check_in' => $this->check_in,
            'check_out' => $this->check_out,
            'room_charge' => $this->room_charge,
            'extra_charges' => $this->extra_charges,
            'status' => $this->status,
            'room' => new RoomResource($this->whenLoaded('room')),
            'guest' => new GuestResource($this->whenLoaded('guest')),
            'rate_plan' => $this->whenLoaded('ratePlan'),
        ];
    }
}
