<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJournalEntryRequest;
use App\Models\JournalEntry;
use App\Repositories\JournalEntryRepository;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class JournalEntryController extends Controller
{
    public function __construct(
        protected JournalEntryRepository $jeRepo,
        protected AccountingService $accountingService,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', JournalEntry::class);

        return $this->renderInertia('Accounting/JournalEntries/Index', [
            'entries' => $this->jeRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', JournalEntry::class);

        return $this->renderInertia('Accounting/JournalEntries/Create');
    }

    public function store(StoreJournalEntryRequest $request): RedirectResponse
    {
        $result = $this->accountingService->createJournalEntry($request->validated());

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('accounting.journal-entries.index', 'Journal entry created successfully');
    }

    public function show(int $id): Response
    {
        $entry = $this->jeRepo->findOrFail($id);
        $this->authorize('view', $entry);

        return $this->renderInertia('Accounting/JournalEntries/Show', [
            'entry' => $entry->load('lines.account', 'property'),
        ]);
    }

    public function post(int $id): RedirectResponse
    {
        $entry = $this->jeRepo->findOrFail($id);
        $this->authorize('update', $entry);

        $result = $this->accountingService->postJournalEntry($id);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function void(int $id, Request $request): RedirectResponse
    {
        $entry = $this->jeRepo->findOrFail($id);
        $this->authorize('update', $entry);
        $validated = $request->validate(['reason' => 'required|string']);

        $result = $this->accountingService->voidJournalEntry($id, $validated['reason']);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function destroy(int $id): RedirectResponse
    {
        $entry = $this->jeRepo->findOrFail($id);
        $this->authorize('delete', $entry);
        $this->jeRepo->delete($id);

        return $this->redirectRoute('accounting.journal-entries.index', 'Journal entry deleted');
    }
}
