<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', \App\Models\Employee::class);
    }

    public function rules(): array
    {
        $employeeId = $this->route('id') ?? $this->route('employee');

        return [
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'employee_code' => 'required|string|max:50|unique:employees,employee_code,' . $employeeId,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'email' => 'nullable|email|max:255|unique:employees,email,' . $employeeId,
            'phone' => 'required|string|max:50',
            'phone_alt' => 'nullable|string|max:50',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'id_type' => 'nullable|string|max:50',
            'id_number' => 'nullable|string|max:100',
            'date_of_joining' => 'required|date',
            'employment_type' => 'required|in:permanent,contract,probation,intern,temporary',
            'employment_status' => 'required|in:active,inactive,terminated,resigned,suspended',
            'basic_salary' => 'nullable|numeric|min:0',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:50',
            'bank_ifsc' => 'nullable|string|max:50',
            'pan_number' => 'nullable|string|max:50',
            'pf_number' => 'nullable|string|max:50',
            'esi_number' => 'nullable|string|max:50',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ];
    }
}
