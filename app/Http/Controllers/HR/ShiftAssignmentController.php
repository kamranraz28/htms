<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\ShiftAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class ShiftAssignmentController extends Controller
{
    public function index(): Response
    {
        $this->authorize('manage-shifts');

        return $this->renderInertia('HR/ShiftAssignments/Index', [
            'assignments' => ShiftAssignment::with('shift', 'employee', 'property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-shifts');

        return $this->renderInertia('HR/ShiftAssignments/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-shifts');

        $validated = $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'employee_id' => 'required|exists:employees,id',
            'property_id' => 'required|exists:properties,id',
            'assignment_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'is_overtime' => 'boolean',
            'notes' => 'nullable|string',
            'status' => 'nullable|string|max:50',
        ]);

        ShiftAssignment::create($validated);

        return $this->redirectRoute('hr.shift-assignments.index', 'Shift assignment created successfully');
    }

    public function edit(int $id): Response
    {
        $assignment = ShiftAssignment::findOrFail($id);
        $this->authorize('manage-shifts');

        return $this->renderInertia('HR/ShiftAssignments/Edit', [
            'assignment' => $assignment->load('shift', 'employee', 'property'),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $assignment = ShiftAssignment::findOrFail($id);
        $this->authorize('manage-shifts');

        $validated = $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'employee_id' => 'required|exists:employees,id',
            'property_id' => 'required|exists:properties,id',
            'assignment_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'is_overtime' => 'boolean',
            'notes' => 'nullable|string',
            'status' => 'nullable|string|max:50',
        ]);

        $assignment->update($validated);

        return $this->redirectRoute('hr.shift-assignments.index', 'Shift assignment updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $assignment = ShiftAssignment::findOrFail($id);
        $this->authorize('manage-shifts');
        $assignment->delete();

        return $this->redirectRoute('hr.shift-assignments.index', 'Shift assignment deleted successfully');
    }
}
