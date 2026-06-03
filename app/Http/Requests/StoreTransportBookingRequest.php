<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreTransportBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\TransportBooking::class);
    }

    public function rules(): array
    {
        return [
            'property_id' => 'required|exists:properties,id',
            'guest_id' => 'required|exists:guests,id',
            'reservation_id' => 'nullable|exists:reservations,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'pickup_location' => 'required|string|max:500',
            'dropoff_location' => 'required|string|max:500',
            'pickup_datetime' => 'required|date',
            'dropoff_datetime' => 'required|date|after:pickup_datetime',
            'trip_type' => 'required|in:one_way,round_trip,multi_stop,hourly',
            'no_of_passengers' => 'required|integer|min:1',
            'distance_km' => 'nullable|numeric|min:0',
            'base_fare' => 'required|numeric|min:0',
            'extra_charges' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:pending,partial,paid,refunded',
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled',
            'notes' => 'nullable|string',
        ];
    }
}
