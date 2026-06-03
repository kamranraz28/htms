<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_id' => $this->property_id,
            'branch_id' => $this->branch_id,
            'department_id' => $this->department_id,
            'designation_id' => $this->designation_id,
            'employee_code' => $this->employee_code,
            'full_name' => $this->first_name . ' ' . $this->last_name,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'email' => $this->email,
            'phone' => $this->phone,
            'date_of_joining' => $this->date_of_joining,
            'employment_type' => $this->employment_type,
            'employment_status' => $this->employment_status,
            'basic_salary' => $this->basic_salary,
            'department' => $this->whenLoaded('department', fn() => ['id' => $this->department->id, 'name' => $this->department->name]),
            'designation' => $this->whenLoaded('designation', fn() => ['id' => $this->designation->id, 'title' => $this->designation->title]),
            'user' => $this->whenLoaded('user', fn() => ['id' => $this->user->id, 'name' => $this->user->name, 'email' => $this->user->email]),
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
