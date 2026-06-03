<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', \App\Models\Room::class);
    }

    public function rules(): array
    {
        $roomId = $this->route('id') ?? $this->route('room');

        return [
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'building_id' => 'nullable|exists:buildings,id',
            'floor_id' => 'nullable|exists:floors,id',
            'room_type_id' => 'nullable|exists:room_types,id',
            'room_number' => 'required|string|max:20|unique:rooms,room_number,' . $roomId,
            'room_name' => 'nullable|string|max:255',
            'floor_plan' => 'nullable|string|max:255',
            'status' => 'required|in:available,occupied,maintenance,housekeeping,reserved,out_of_order',
            'notes' => 'nullable|string',
        ];
    }
}
