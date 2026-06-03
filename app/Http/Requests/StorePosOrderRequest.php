<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StorePosOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\PosOrder::class);
    }

    public function rules(): array
    {
        return [
            'outlet_id' => 'required|exists:outlets,id',
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'table_id' => 'nullable|exists:tables,id',
            'guest_id' => 'nullable|exists:guests,id',
            'reservation_id' => 'nullable|exists:reservations,id',
            'order_type' => 'required|in:dine_in,takeaway,delivery,room_service',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.notes' => 'nullable|string',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'notes' => 'nullable|string',
        ];
    }
}
