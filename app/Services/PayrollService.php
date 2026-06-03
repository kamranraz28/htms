<?php

namespace App\Services;

use App\Repositories\PayrollRepository;
use App\Repositories\EmployeeRepository;
use App\Repositories\AttendanceRepository;

class PayrollService extends BaseService
{
    public function __construct(
        protected PayrollRepository $payrollRepo,
        protected EmployeeRepository $employeeRepo,
        protected AttendanceRepository $attendanceRepo,
    ) {}

    public function calculatePayroll($employeeId, $month, $year): array
    {
        return $this->tryCatch(function () use ($employeeId, $month, $year) {
            $employee   = $this->employeeRepo->findOrFail($employeeId);
            $attendance = $this->attendanceRepo->getAttendanceByMonth($employeeId, $month, $year);

            $workingDays    = $attendance->where('status', 'present')->count();
            $absences       = $attendance->where('status', 'absent')->count();
            $overtimeHours  = $attendance->sum('overtime_hours');

            $basicPay       = $employee->basic_salary;
            $dailyRate      = $basicPay / 30;
            $overtimeRate   = $dailyRate / 8 * 1.5;
            $overtimePay    = $overtimeHours * $overtimeRate;
            $allowances     = $employee->allowances ?? 0;
            $deductions     = ($absences * $dailyRate) + ($employee->deductions ?? 0);
            $netPay         = $basicPay + $overtimePay + $allowances - $deductions;

            $payroll = $this->payrollRepo->create([
                'employee_id'    => $employeeId,
                'property_id'    => $employee->property_id,
                'pay_period'     => $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT),
                'basic_pay'      => $basicPay,
                'overtime_pay'   => $overtimePay,
                'allowances'     => $allowances,
                'deductions'     => $deductions,
                'net_pay'        => $netPay,
                'working_days'   => $workingDays,
                'overtime_hours' => $overtimeHours,
                'status'         => 'calculated',
            ]);

            return $this->success($payroll->load('employee'), 'Payroll calculated');
        });
    }

    public function processPayroll($payrollId): array
    {
        return $this->tryCatch(function () use ($payrollId) {
            $payroll = $this->payrollRepo->update($payrollId, [
                'status'       => 'processed',
                'processed_at' => now(),
                'processed_by' => auth()->id(),
            ]);
            return $this->success($payroll, 'Payroll processed successfully');
        });
    }

    public function generatePayslip($payrollId): array
    {
        return $this->tryCatch(function () use ($payrollId) {
            $payroll = $this->payrollRepo->findOrFail($payrollId);
            $payslip = [
                'employee_name'   => $payroll->employee->full_name,
                'employee_code'   => $payroll->employee->employee_code,
                'department'      => $payroll->employee->department?->name,
                'pay_period'      => $payroll->pay_period,
                'earnings'        => [
                    'basic_pay'    => $payroll->basic_pay,
                    'overtime_pay' => $payroll->overtime_pay,
                    'allowances'   => $payroll->allowances,
                    'total'        => $payroll->basic_pay + $payroll->overtime_pay + $payroll->allowances,
                ],
                'deductions'      => [
                    'total_deductions' => $payroll->deductions,
                ],
                'net_pay'         => $payroll->net_pay,
                'status'          => $payroll->status,
            ];
            return $this->success($payslip, 'Payslip generated');
        });
    }

    public function processBulkPayroll($propertyId, $month, $year): array
    {
        return $this->tryCatch(function () use ($propertyId, $month, $year) {
            $employees = $this->employeeRepo->findByProperty($propertyId);
            $results   = [];

            foreach ($employees as $employee) {
                $result = $this->calculatePayroll($employee->id, $month, $year);
                if ($result['success']) {
                    $this->processPayroll($result['data']->id);
                    $results[] = $result['data'];
                }
            }

            return $this->success($results, 'Bulk payroll processed for ' . count($results) . ' employees');
        });
    }
}
