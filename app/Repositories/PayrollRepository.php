<?php

namespace App\Repositories;

use App\Models\Payroll;

class PayrollRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Payroll::class;
    }

    public function findByEmployee($employeeId)
    {
        return $this->model->where('employee_id', $employeeId)->get();
    }

    public function findByPropertyAndMonth($propertyId, $month, $year)
    {
        return $this->model->where('property_id', $propertyId)
            ->whereMonth('pay_period', $month)
            ->whereYear('pay_period', $year)
            ->get();
    }
}
