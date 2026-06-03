<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', \App\Models\Reservation::class);
    }

    public function rules(): array
    {
        return [
            'rate_plan_id' => 'nullable|exists:rate_plans,id',
            'check_in_date' => 'nullable|date',
            'check_out_date' => 'nullable|date|after:check_in_date',
            'no_of_adults' => 'nullable|integer|min:1',
            'no_of_children' => 'nullable|integer|min:0',
            'no_of_rooms' => 'nullable|integer|min:1',
            'total_amount' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'nullable|in:pending,partial,paid,refunded',
            'booking_status' => 'nullable|in:pending,confirmed,checked_in,checked_out,cancelled,no_show',
            'special_requests' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }
}
