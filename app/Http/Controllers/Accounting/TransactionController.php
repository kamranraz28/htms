<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Repositories\ChartOfAccountRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class TransactionController extends Controller
{
    public function __construct(
        protected PropertyRepository $propertyRepo,
        protected ChartOfAccountRepository $accountRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Transaction::class);

        return $this->renderInertia('Accounting/Transactions/Index', [
            'transactions' => Transaction::with('account', 'property')
                ->orderBy('transaction_date', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Transaction::class);

        return $this->renderInertia('Accounting/Transactions/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'accounts' => $this->accountRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Transaction::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'account_id' => 'required|exists:chart_of_accounts,id',
            'transaction_date' => 'required|date',
            'type' => 'required|in:debit,credit',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'reference_type' => 'nullable|string|max:100',
            'reference_id' => 'nullable|integer',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'notes' => 'nullable|string',
        ]);

        Transaction::create($validated);

        return $this->redirectRoute('accounting.transactions.index', 'Transaction recorded successfully');
    }

    public function show(int $id): Response
    {
        $transaction = Transaction::with('account', 'property', 'paymentMethod')->findOrFail($id);
        $this->authorize('view', $transaction);

        return $this->renderInertia('Accounting/Transactions/Show', [
            'transaction' => $transaction,
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $transaction = Transaction::findOrFail($id);
        $this->authorize('delete', $transaction);
        $transaction->delete();

        return $this->redirectRoute('accounting.transactions.index', 'Transaction deleted');
    }
}
