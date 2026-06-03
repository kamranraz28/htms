<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\NightAudit;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class NightAuditController extends Controller
{
    public function __construct(protected ReservationService $reservationService) {}

    public function index(): Response
    {
        $this->authorize('viewNightAudit');

        return $this->renderInertia('PMS/NightAudits/Index', [
            'audits' => NightAudit::with('property', 'branch', 'createdBy')
                ->orderBy('audit_date', 'desc')
                ->paginate($this->getPerPage()),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('runNightAudit');

        return $this->renderInertia('PMS/NightAudits/Run', [
            'lastAudit' => NightAudit::latest()->first(),
            'todaySummary' => $this->reservationService->getDailySummary(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('runNightAudit');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'notes' => 'nullable|string',
        ]);

        $result = $this->reservationService->runNightAudit($validated);

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('pms.night-audits.index', 'Night audit completed successfully');
    }

    public function show(int $id): Response
    {
        $this->authorize('viewNightAudit');
        $audit = NightAudit::with('property', 'branch', 'createdBy')->findOrFail($id);

        return $this->renderInertia('PMS/NightAudits/Show', ['audit' => $audit]);
    }
}
