<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreRoomTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\RoomType::class);
    }

    public function rules(): array
    {
        return [
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'room_category_id' => 'nullable|exists:room_categories,id',
            'code' => 'required|string|max:50|unique:room_types,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_adults' => 'required|integer|min:1',
            'max_children' => 'required|integer|min:0',
            'max_occupancy' => 'required|integer|min:1',
            'size_sqft' => 'nullable|numeric|min:0',
            'bed_configuration' => 'nullable|string|max:255',
            'amenities' => 'nullable|array',
            'photos' => 'nullable|array',
            'base_price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ];
    }
}
