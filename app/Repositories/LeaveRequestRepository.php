<?php

namespace App\Repositories;

use App\Models\LeaveRequest;

class LeaveRequestRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return LeaveRequest::class;
    }

    public function findByEmployee($employeeId)
    {
        return $this->model->where('employee_id', $employeeId)->get();
    }

    public function findByStatus($status)
    {
        return $this->model->where('status', $status)->get();
    }
}
