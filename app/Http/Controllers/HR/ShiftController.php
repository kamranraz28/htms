<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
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
        $this->authorize('viewAny', Shift::class);

        return $this->renderInertia('HR/Shifts/Index', [
            'shifts' => Shift::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Shift::class);

        return $this->renderInertia('HR/Shifts/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Shift::class);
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
        $this->authorize('update', $shift);

        return $this->renderInertia('HR/Shifts/Edit', [
            'shift' => $shift,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $shift = Shift::findOrFail($id);
        $this->authorize('update', $shift);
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
        $this->authorize('delete', $shift);
        $shift->delete();

        return $this->redirectRoute('hr.shifts.index', 'Shift deleted successfully');
    }

    public function assign(Request $request): RedirectResponse
    {
        $this->authorize('create', ShiftAssignment::class);
        $validated = $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'employee_id' => 'required|exists:employees,id',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after_or_equal:effective_from',
        ]);

        ShiftAssignment::create($validated);

        return $this->redirectBack('Shift assigned successfully');
    }

    public function assignments(): Response
    {
        $this->authorize('viewAny', ShiftAssignment::class);

        return $this->renderInertia('HR/Shifts/Assignments', [
            'assignments' => ShiftAssignment::with('shift', 'employee.department')->paginate($this->getPerPage()),
        ]);
    }
}
