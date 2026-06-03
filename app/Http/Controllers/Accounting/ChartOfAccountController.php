<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\ChartOfAccount;
use App\Repositories\ChartOfAccountRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class ChartOfAccountController extends Controller
{
    public function __construct(
        protected ChartOfAccountRepository $accountRepo,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', ChartOfAccount::class);

        return $this->renderInertia('Accounting/ChartOfAccounts/Index', [
            'accounts' => ChartOfAccount::with('accountCategory', 'property')
                ->orderBy('code')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', ChartOfAccount::class);

        return $this->renderInertia('Accounting/ChartOfAccounts/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', ChartOfAccount::class);
        $validated = $request->validate([
            'account_category_id' => 'nullable|exists:account_categories,id',
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:chart_of_accounts,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'opening_balance' => 'nullable|numeric',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ]);

        $this->accountRepo->create($validated);

        return $this->redirectRoute('accounting.chart-of-accounts.index', 'Account created successfully');
    }

    public function edit(int $id): Response
    {
        $account = $this->accountRepo->findOrFail($id);
        $this->authorize('update', $account);

        return $this->renderInertia('Accounting/ChartOfAccounts/Edit', [
            'account' => $account,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $account = $this->accountRepo->findOrFail($id);
        $this->authorize('update', $account);
        $validated = $request->validate([
            'account_category_id' => 'nullable|exists:account_categories,id',
            'code' => 'required|string|max:50|unique:chart_of_accounts,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'opening_balance' => 'nullable|numeric',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ]);

        $this->accountRepo->update($id, $validated);

        return $this->redirectRoute('accounting.chart-of-accounts.index', 'Account updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $account = $this->accountRepo->findOrFail($id);
        $this->authorize('delete', $account);
        $this->accountRepo->delete($id);

        return $this->redirectRoute('accounting.chart-of-accounts.index', 'Account deleted successfully');
    }
}
