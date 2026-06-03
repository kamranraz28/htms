<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Repositories\CostCenterRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class BudgetController extends Controller
{
    public function __construct(
        protected PropertyRepository $propertyRepo,
        protected CostCenterRepository $costCenterRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Budget::class);

        return $this->renderInertia('Accounting/Budgets/Index', [
            'budgets' => Budget::with('property', 'costCenter', 'account')
                ->orderBy('fiscal_year', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Budget::class);

        return $this->renderInertia('Accounting/Budgets/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'costCenters' => $this->costCenterRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Budget::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'cost_center_id' => 'nullable|exists:cost_centers,id',
            'account_id' => 'nullable|exists:chart_of_accounts,id',
            'fiscal_year' => 'required|integer|min:2020',
            'budget_type' => 'required|in:operational,capital,revenue,project',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,approved,rejected,closed',
        ]);

        Budget::create($validated);

        return $this->redirectRoute('accounting.budgets.index', 'Budget created successfully');
    }

    public function edit(int $id): Response
    {
        $budget = Budget::findOrFail($id);
        $this->authorize('update', $budget);

        return $this->renderInertia('Accounting/Budgets/Edit', [
            'budget' => $budget,
            'properties' => $this->propertyRepo->getActiveProperties(),
            'costCenters' => $this->costCenterRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $budget = Budget::findOrFail($id);
        $this->authorize('update', $budget);
        $validated = $request->validate([
            'cost_center_id' => 'nullable|exists:cost_centers,id',
            'account_id' => 'nullable|exists:chart_of_accounts,id',
            'budget_type' => 'required|in:operational,capital,revenue,project',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,approved,rejected,closed',
        ]);

        $budget->update($validated);

        return $this->redirectRoute('accounting.budgets.index', 'Budget updated successfully');
    }

    public function approve(int $id): RedirectResponse
    {
        $budget = Budget::findOrFail($id);
        $this->authorize('update', $budget);
        $budget->update(['status' => 'approved']);

        return $this->redirectBack('Budget approved');
    }

    public function destroy(int $id): RedirectResponse
    {
        $budget = Budget::findOrFail($id);
        $this->authorize('delete', $budget);
        $budget->delete();

        return $this->redirectRoute('accounting.budgets.index', 'Budget deleted successfully');
    }
}
