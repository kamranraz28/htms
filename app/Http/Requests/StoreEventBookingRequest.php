<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreEventBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\EventBooking::class);
    }

    public function rules(): array
    {
        return [
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'hall_id' => 'required|exists:banquet_halls,id',
            'event_type_id' => 'required|exists:event_types,id',
            'guest_id' => 'required|exists:guests,id',
            'event_name' => 'required|string|max:255',
            'event_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'setup_time' => 'nullable',
            'expected_guests' => 'required|integer|min:1',
            'confirmed_guests' => 'nullable|integer|min:1',
            'catering_required' => 'boolean',
            'catering_notes' => 'nullable|string',
            'menu_selected' => 'nullable|array',
            'total_amount' => 'required|numeric|min:0',
            'advance_amount' => 'nullable|numeric|min:0',
            'balance_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:pending,partial,paid,refunded',
            'booking_status' => 'required|in:pending,confirmed,completed,cancelled',
            'special_requests' => 'nullable|string',
            'notes' => 'nullable|string',
            'resources' => 'nullable|array',
            'resources.*.resource_id' => 'exists:event_resources,id',
            'resources.*.quantity' => 'integer|min:1',
        ];
    }
}
