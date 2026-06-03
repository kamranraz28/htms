<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreCheckOutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\CheckOut::class);
    }

    public function rules(): array
    {
        return [
            'reservation_id' => 'required|exists:reservations,id',
            'room_id' => 'sometimes|exists:rooms,id',
            'guest_id' => 'sometimes|exists:guests,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'final_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'balance' => 'required|numeric',
            'payment_status' => 'required|in:paid,pending,partial',
            'notes' => 'nullable|string',
            'charges' => 'nullable|array',
            'charges.*.description' => 'required|string',
            'charges.*.amount' => 'required|numeric|min:0',
        ];
    }
}
