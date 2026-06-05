<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Repositories\AttendanceRepository;
use App\Repositories\EmployeeRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceRepository $attendanceRepo,
        protected EmployeeRepository $employeeRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-attendance');

        return $this->renderInertia('HR/Attendances/Index', [
            'attendances' => $this->attendanceRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-attendance');

        return $this->renderInertia('HR/Attendances/Create', [
            'employees' => $this->employeeRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-attendance');
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'required|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:present,absent,late,half_day,holiday,leave',
            'notes' => 'nullable|string',
        ]);

        $employee = \App\Models\Employee::findOrFail($validated['employee_id']);
        $data = $validated + ['property_id' => $employee->property_id];

        Attendance::updateOrCreate(
            ['employee_id' => $data['employee_id'], 'date' => $data['date']],
            $data
        );

        return $this->redirectRoute('hr.attendances.index', 'Attendance marked successfully');
    }

    public function markBulk(Request $request): RedirectResponse
    {
        $this->authorize('manage-attendance');
        $validated = $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'required|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,half_day,holiday,leave',
        ]);

        $firstEmployee = \App\Models\Employee::findOrFail($validated['employee_ids'][0]);
        $propertyId = $firstEmployee->property_id;

        foreach ($validated['employee_ids'] as $employeeId) {
            Attendance::updateOrCreate(
                ['employee_id' => $employeeId, 'date' => $validated['date']],
                [
                    'property_id' => $propertyId,
                    'check_in' => $validated['check_in'],
                    'check_out' => $validated['check_out'],
                    'status' => $validated['status'],
                ]
            );
        }

        return $this->redirectRoute('hr.attendances.index', 'Bulk attendance marked');
    }

    public function report(Request $request): Response
    {
        $this->authorize('manage-attendance');

        $query = Attendance::with('employee.department', 'employee.designation');
        if ($request->filled('start_date')) {
            $query->where('attendance_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('attendance_date', '<=', $request->end_date);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('department_id')) {
            $query->whereHas('employee', fn($q) => $q->where('department_id', $request->department_id));
        }

        return $this->renderInertia('HR/Attendances/Report', [
            'attendances' => $query->orderBy('attendance_date', 'desc')->paginate($this->getPerPage()),
            'filters' => $request->only(['start_date', 'end_date', 'employee_id', 'department_id']),
        ]);
    }

    public function edit(int $id): Response
    {
        $attendance = Attendance::findOrFail($id);
        $this->authorize('manage-attendance');

        return $this->renderInertia('HR/Attendances/Edit', [
            'attendance' => $attendance,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $attendance = Attendance::findOrFail($id);
        $this->authorize('manage-attendance');
        $validated = $request->validate([
            'check_in' => 'required|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:present,absent,late,half_day,holiday,leave',
            'notes' => 'nullable|string',
        ]);

        $attendance->update($validated);

        return $this->redirectRoute('hr.attendances.index', 'Attendance updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $attendance = Attendance::findOrFail($id);
        $this->authorize('manage-attendance');
        $attendance->delete();

        return $this->redirectRoute('hr.attendances.index', 'Attendance deleted successfully');
    }
}
