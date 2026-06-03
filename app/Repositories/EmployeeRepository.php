<?php

namespace App\Repositories;

use App\Models\Employee;

class EmployeeRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Employee::class;
    }

    public function findByDepartment($departmentId)
    {
        return $this->model->where('department_id', $departmentId)->get();
    }

    public function findByProperty($propertyId)
    {
        return $this->model->where('property_id', $propertyId)->get();
    }
}
