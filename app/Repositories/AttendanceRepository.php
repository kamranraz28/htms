<?php

namespace App\Repositories;

use App\Models\Attendance;

class AttendanceRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Attendance::class;
    }

    public function findByEmployeeAndDate($employeeId, $date)
    {
        return $this->model->where('employee_id', $employeeId)
            ->whereDate('date', $date)
            ->first();
    }

    public function getAttendanceByMonth($employeeId, $month, $year)
    {
        return $this->model->where('employee_id', $employeeId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();
    }
}
