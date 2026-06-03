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
        $this->authorize('viewAny', LeaveRequest::class);

        return $this->renderInertia('HR/Leaves/Index', [
            'leaves' => LeaveRequest::with('employee.department', 'leaveType', 'approvedBy')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', LeaveRequest::class);

        return $this->renderInertia('HR/Leaves/Create', [
            'employees' => $this->employeeRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', LeaveRequest::class);
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'is_half_day' => 'boolean',
        ]);

        LeaveRequest::create($validated + ['status' => 'pending']);

        return $this->redirectRoute('hr.leaves.index', 'Leave request submitted');
    }

    public function approve(int $id): RedirectResponse
    {
        $leave = LeaveRequest::findOrFail($id);
        $this->authorize('approve', $leave);
        $leave->update(['status' => 'approved', 'approved_by' => auth()->id(), 'approved_at' => now()]);

        return $this->redirectBack('Leave approved');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $leave = LeaveRequest::findOrFail($id);
        $this->authorize('approve', $leave);
        $validated = $request->validate(['rejection_reason' => 'required|string']);

        $leave->update(['status' => 'rejected', 'rejection_reason' => $validated['rejection_reason'], 'approved_by' => auth()->id()]);

        return $this->redirectBack('Leave rejected');
    }

    public function destroy(int $id): RedirectResponse
    {
        $leave = LeaveRequest::findOrFail($id);
        $this->authorize('delete', $leave);
        $leave->delete();

        return $this->redirectRoute('hr.leaves.index', 'Leave request deleted');
    }
}
