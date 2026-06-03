<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Repositories\EmployeeRepository;
use App\Repositories\PayrollRepository;
use App\Services\PayrollService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class PayrollController extends Controller
{
    public function __construct(
        protected PayrollRepository $payrollRepo,
        protected PayrollService $payrollService,
        protected EmployeeRepository $employeeRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Payroll::class);

        return $this->renderInertia('HR/Payrolls/Index', [
            'payrolls' => Payroll::with('employee.department')
                ->orderBy('payroll_date', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Payroll::class);

        return $this->renderInertia('HR/Payrolls/Create');
    }

    public function generate(Request $request): RedirectResponse
    {
        $this->authorize('create', Payroll::class);
        $validated = $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020',
            'employee_ids' => 'nullable|array',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        $result = $this->payrollService->generatePayroll($validated['month'], $validated['year'], $validated['employee_ids'] ?? null);

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('hr.payrolls.index', 'Payroll generated successfully');
    }

    public function show(int $id): Response
    {
        $payroll = $this->payrollRepo->findOrFail($id);
        $this->authorize('view', $payroll);

        return $this->renderInertia('HR/Payrolls/Show', [
            'payroll' => $payroll->load('employee.department', 'employee.designation'),
        ]);
    }

    public function process(int $id): RedirectResponse
    {
        $payroll = $this->payrollRepo->findOrFail($id);
        $this->authorize('update', $payroll);

        $result = $this->payrollService->processPayroll($id);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function processBulk(Request $request): RedirectResponse
    {
        $this->authorize('update', Payroll::class);
        $validated = $request->validate([
            'payroll_ids' => 'required|array',
            'payroll_ids.*' => 'exists:payrolls,id',
        ]);

        foreach ($validated['payroll_ids'] as $id) {
            $this->payrollService->processPayroll($id);
        }

        return $this->redirectBack('Bulk processing completed');
    }

    public function viewPayslip(int $id): Response
    {
        $payroll = $this->payrollRepo->findOrFail($id);
        $this->authorize('view', $payroll);

        return $this->renderInertia('HR/Payrolls/Payslip', [
            'payroll' => $payroll->load('employee.department', 'employee.designation'),
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $payroll = $this->payrollRepo->findOrFail($id);
        $this->authorize('delete', $payroll);
        $this->payrollRepo->delete($id);

        return $this->redirectRoute('hr.payrolls.index', 'Payroll deleted successfully');
    }
}
