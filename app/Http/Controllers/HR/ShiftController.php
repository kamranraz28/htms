<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\ShiftAssignment;
use App\Repositories\EmployeeRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class ShiftController extends Controller
{
    public function __construct(
        protected PropertyRepository $propertyRepo,
        protected EmployeeRepository $employeeRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-shifts');

        return $this->renderInertia('HR/Shifts/Index', [
            'shifts' => Shift::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-shifts');

        return $this->renderInertia('HR/Shifts/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-shifts');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|different:start_time',
            'grace_late_minutes' => 'nullable|integer|min:0',
            'grace_early_minutes' => 'nullable|integer|min:0',
            'overtime_rate' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        Shift::create($validated);

        return $this->redirectRoute('hr.shifts.index', 'Shift created successfully');
    }

    public function edit(int $id): Response
    {
        $shift = Shift::findOrFail($id);
        $this->authorize('manage-shifts');

        return $this->renderInertia('HR/Shifts/Edit', [
            'shift' => $shift,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $shift = Shift::findOrFail($id);
        $this->authorize('manage-shifts');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|different:start_time',
            'grace_late_minutes' => 'nullable|integer|min:0',
            'grace_early_minutes' => 'nullable|integer|min:0',
            'overtime_rate' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $shift->update($validated);

        return $this->redirectRoute('hr.shifts.index', 'Shift updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $shift = Shift::findOrFail($id);
        $this->authorize('manage-shifts');
        $shift->delete();

        return $this->redirectRoute('hr.shifts.index', 'Shift deleted successfully');
    }

    public function assign(Request $request): RedirectResponse
    {
        $this->authorize('manage-shifts');
        $validated = $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_recurring' => 'boolean',
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);
        ShiftAssignment::create($validated + ['property_id' => $employee->property_id]);

        return $this->redirectBack('Shift assigned successfully');
    }

    public function assignments(): Response
    {
        $this->authorize('manage-shifts');

        return $this->renderInertia('HR/Shifts/Assignments', [
            'assignments' => ShiftAssignment::with('shift', 'employee.department')->paginate($this->getPerPage()),
        ]);
    }
}
