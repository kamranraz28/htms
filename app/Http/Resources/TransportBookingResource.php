<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransportBookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_id' => $this->property_id,
            'guest_id' => $this->guest_id,
            'reservation_id' => $this->reservation_id,
            'vehicle_id' => $this->vehicle_id,
            'driver_id' => $this->driver_id,
            'booking_reference' => $this->booking_reference,
            'pickup_location' => $this->pickup_location,
            'dropoff_location' => $this->dropoff_location,
            'pickup_datetime' => $this->pickup_datetime,
            'dropoff_datetime' => $this->dropoff_datetime,
            'trip_type' => $this->trip_type,
            'no_of_passengers' => $this->no_of_passengers,
            'distance_km' => $this->distance_km,
            'base_fare' => $this->base_fare,
            'extra_charges' => $this->extra_charges,
            'total_amount' => $this->total_amount,
            'payment_status' => $this->payment_status,
            'status' => $this->status,
            'notes' => $this->notes,
            'guest' => new GuestResource($this->whenLoaded('guest')),
            'vehicle' => $this->whenLoaded('vehicle', fn() => [
                'id' => $this->vehicle->id,
                'registration_number' => $this->vehicle->registration_number,
                'make' => $this->vehicle->make,
                'model' => $this->vehicle->model,
            ]),
            'driver' => $this->whenLoaded('driver', fn() => [
                'id' => $this->driver->id,
                'name' => $this->driver->employee?->first_name . ' ' . $this->driver->employee?->last_name,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
