<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Repositories\EmployeeRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class LoanController extends Controller
{
    public function __construct(protected EmployeeRepository $employeeRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Loan::class);

        return $this->renderInertia('HR/Loans/Index', [
            'loans' => Loan::with('employee.department')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Loan::class);

        return $this->renderInertia('HR/Loans/Create', [
            'employees' => $this->employeeRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Loan::class);
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'loan_type' => 'required|in:personal,advance,medical,education,emergency,other',
            'amount' => 'required|numeric|min:0',
            'interest_rate' => 'nullable|numeric|min:0|max:100',
            'repayment_period_months' => 'required|integer|min:1',
            'monthly_installment' => 'required|numeric|min:0',
            'purpose' => 'nullable|string',
            'approval_date' => 'nullable|date',
            'disbursement_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        Loan::create($validated + ['status' => 'pending']);

        return $this->redirectRoute('hr.loans.index', 'Loan application submitted');
    }

    public function show(int $id): Response
    {
        $loan = Loan::with('employee.department')->findOrFail($id);
        $this->authorize('view', $loan);

        return $this->renderInertia('HR/Loans/Show', ['loan' => $loan]);
    }

    public function approve(int $id): RedirectResponse
    {
        $loan = Loan::findOrFail($id);
        $this->authorize('update', $loan);
        $loan->update(['status' => 'approved', 'approval_date' => now(), 'approved_by' => auth()->id()]);

        return $this->redirectBack('Loan approved');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $loan = Loan::findOrFail($id);
        $this->authorize('update', $loan);
        $validated = $request->validate(['rejection_reason' => 'required|string']);

        $loan->update(['status' => 'rejected', 'rejection_reason' => $validated['rejection_reason']]);

        return $this->redirectBack('Loan rejected');
    }

    public function disburse(int $id): RedirectResponse
    {
        $loan = Loan::findOrFail($id);
        $this->authorize('update', $loan);
        $loan->update(['status' => 'disbursed', 'disbursement_date' => now()]);

        return $this->redirectBack('Loan disbursed');
    }

    public function destroy(int $id): RedirectResponse
    {
        $loan = Loan::findOrFail($id);
        $this->authorize('delete', $loan);
        $loan->delete();

        return $this->redirectRoute('hr.loans.index', 'Loan deleted successfully');
    }
}
