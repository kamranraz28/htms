<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\Reservation::class);
    }

    public function rules(): array
    {
        return [
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'guest_id' => 'required|exists:guests,id',
            'rate_plan_id' => 'nullable|exists:rate_plans,id',
            'promo_code_id' => 'nullable|exists:promo_codes,id',
            'coupon_id' => 'nullable|exists:coupons,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'no_of_adults' => 'required|integer|min:1',
            'no_of_children' => 'nullable|integer|min:0',
            'no_of_rooms' => 'required|integer|min:1',
            'total_night' => 'nullable|integer|min:1',
            'room_charge' => 'nullable|numeric|min:0',
            'extra_charges' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'balance_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:pending,partial,paid,refunded',
            'booking_status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled,no_show',
            'source' => 'nullable|string|max:100',
            'booking_channel' => 'nullable|string|max:100',
            'special_requests' => 'nullable|string',
            'notes' => 'nullable|string',
            'rooms' => 'nullable|array',
            'rooms.*.room_id' => 'exists:rooms,id',
        ];
    }
}
