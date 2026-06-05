<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Repositories\EmployeeRepository;
use App\Repositories\LeaveRequestRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class LeaveController extends Controller
{
    public function __construct(
        protected LeaveRequestRepository $leaveRepo,
        protected EmployeeRepository $employeeRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-leave');

        return $this->renderInertia('HR/Leaves/Index', [
            'leaves' => LeaveRequest::with('employee.department', 'leaveType', 'approvedBy')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-leave');

        return $this->renderInertia('HR/Leaves/Create', [
            'employees' => $this->employeeRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-leave');
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'is_half_day' => 'boolean',
        ]);

        $employee = \App\Models\Employee::findOrFail($validated['employee_id']);
        LeaveRequest::create($validated + ['property_id' => $employee->property_id, 'status' => 'pending']);

        return $this->redirectRoute('hr.leaves.index', 'Leave request submitted');
    }

    public function approve(int $id): RedirectResponse
    {
        $leave = LeaveRequest::findOrFail($id);
        $this->authorize('manage-leave');
        $leave->update(['status' => 'approved', 'approved_by' => auth()->id(), 'approved_at' => now()]);

        return $this->redirectBack('Leave approved');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $leave = LeaveRequest::findOrFail($id);
        $this->authorize('manage-leave');
        $validated = $request->validate(['rejection_reason' => 'required|string']);

        $leave->update(['status' => 'rejected', 'rejection_reason' => $validated['rejection_reason'], 'approved_by' => auth()->id()]);

        return $this->redirectBack('Leave rejected');
    }

    public function destroy(int $id): RedirectResponse
    {
        $leave = LeaveRequest::findOrFail($id);
        $this->authorize('manage-leave');
        $leave->delete();

        return $this->redirectRoute('hr.leaves.index', 'Leave request deleted');
    }
}
