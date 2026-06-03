<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreCheckInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\CheckIn::class);
    }

    public function rules(): array
    {
        return [
            'reservation_id' => 'required|exists:reservations,id',
            'room_id' => 'sometimes|exists:rooms,id',
            'guest_id' => 'sometimes|exists:guests,id',
            'id_verified' => 'boolean',
            'id_scan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'advance_payment' => 'nullable|numeric|min:0',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'special_requests' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }
}
