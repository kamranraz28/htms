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
            'property_id' => 'nullable|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'employee_code' => 'required|string|max:50|unique:employees,employee_code,' . $employeeId,
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:employees,email,' . $employeeId,
            'phone' => 'nullable|string|max:50',
            'alternate_phone' => 'nullable|string|max:50',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'present_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
            'nationality' => 'nullable|string|max:100',
            'joining_date' => 'required|date',
            'employment_type' => 'nullable|in:permanent,contract,probation,intern,temporary',
            'employment_status' => 'nullable|in:active,inactive,terminated,resigned,suspended',
            'basic_salary' => 'nullable|numeric|min:0',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:50',
            'emergency_contact_relation' => 'nullable|string|max:100',
        ];
    }
}
