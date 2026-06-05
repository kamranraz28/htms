<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Repositories\InvoiceRepository;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class InvoiceController extends Controller
{
    public function __construct(
        protected InvoiceRepository $invoiceRepo,
        protected AccountingService $accountingService,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Invoice::class);

        return $this->renderInertia('Accounting/Invoices/Index', [
            'invoices' => $this->invoiceRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Invoice::class);

        return $this->renderInertia('Accounting/Invoices/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Invoice::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'guest_id' => 'nullable|exists:guests,id',
            'reservation_id' => 'nullable|exists:reservations,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'invoice_type' => 'required|in:room,food,banquet,transport,other',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total' => 'required|numeric|min:0',
        ]);

        $invoice = Invoice::create($validated);
        foreach ($validated['items'] as $item) {
            $invoice->invoiceItems()->create($item);
        }

        return $this->redirectRoute('accounting.invoices.show', 'Invoice created successfully', ['invoice' => $invoice->id]);
    }

    public function show(int $id): Response
    {
        $invoice = $this->invoiceRepo->findOrFail($id);
        $this->authorize('view', $invoice);

        return $this->renderInertia('Accounting/Invoices/Show', [
            'invoice' => $invoice->load('property', 'guest', 'reservation', 'invoiceItems', 'invoicePayments'),
        ]);
    }

    public function edit(int $id): Response
    {
        $invoice = $this->invoiceRepo->findOrFail($id);
        $this->authorize('update', $invoice);

        return $this->renderInertia('Accounting/Invoices/Edit', [
            'invoice' => $invoice->load('invoiceItems'),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $invoice = $this->invoiceRepo->findOrFail($id);
        $this->authorize('update', $invoice);
        $validated = $request->validate([
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'required|in:draft,sent,paid,overdue,cancelled',
        ]);

        $this->invoiceRepo->update($id, $validated);

        return $this->redirectRoute('accounting.invoices.index', 'Invoice updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $invoice = $this->invoiceRepo->findOrFail($id);
        $this->authorize('delete', $invoice);
        $this->invoiceRepo->delete($id);

        return $this->redirectRoute('accounting.invoices.index', 'Invoice deleted successfully');
    }

    public function confirmSend(int $id): Response
    {
        $invoice = $this->invoiceRepo->findOrFail($id);
        $this->authorize('update', $invoice);

        return $this->renderInertia('Accounting/Invoices/Send', [
            'invoice' => $invoice->load('property', 'guest'),
        ]);
    }

    public function send(Request $request, int $id): RedirectResponse
    {
        $invoice = $this->invoiceRepo->findOrFail($id);
        $this->authorize('update', $invoice);
        $validated = $request->validate([
            'email' => 'required|email',
            'message' => 'nullable|string',
        ]);

        $invoice->update(['status' => 'sent']);

        return $this->redirectRoute('accounting.invoices.index', 'Invoice sent successfully');
    }
}
