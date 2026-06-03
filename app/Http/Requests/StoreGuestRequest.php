<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreGuestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\Guest::class);
    }

    public function rules(): array
    {
        return [
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'guest_category_id' => 'nullable|exists:guest_categories,id',
            'travel_agent_id' => 'nullable|exists:travel_agents,id',
            'guest_company_id' => 'nullable|exists:guest_companies,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'email' => 'nullable|email|max:255|unique:guests,email',
            'phone' => 'required|string|max:50',
            'phone_alt' => 'nullable|string|max:50',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'nationality' => 'nullable|string|max:100',
            'id_type' => 'nullable|string|max:50',
            'id_number' => 'nullable|string|max:100',
            'id_issue_date' => 'nullable|date',
            'id_expiry_date' => 'nullable|date|after:id_issue_date',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive,blocked',
        ];
    }
}
