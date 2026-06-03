<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\TravelAgent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class TravelAgentController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', TravelAgent::class);

        return $this->renderInertia('PMS/TravelAgents/Index', [
            'travelAgents' => TravelAgent::paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', TravelAgent::class);

        return $this->renderInertia('PMS/TravelAgents/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', TravelAgent::class);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:travel_agents,code',
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'commission_percentage' => 'nullable|numeric|min:0|max:100',
            'contract_start' => 'nullable|date',
            'contract_end' => 'nullable|date|after_or_equal:contract_start',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        TravelAgent::create($validated);

        return $this->redirectRoute('pms.travel-agents.index', 'Travel agent created successfully');
    }

    public function show(int $id): Response
    {
        $travelAgent = TravelAgent::with('guests')->findOrFail($id);
        $this->authorize('view', $travelAgent);

        return $this->renderInertia('PMS/TravelAgents/Show', ['travelAgent' => $travelAgent]);
    }

    public function edit(int $id): Response
    {
        $travelAgent = TravelAgent::findOrFail($id);
        $this->authorize('update', $travelAgent);

        return $this->renderInertia('PMS/TravelAgents/Edit', ['travelAgent' => $travelAgent]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $travelAgent = TravelAgent::findOrFail($id);
        $this->authorize('update', $travelAgent);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:travel_agents,code,' . $id,
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'commission_percentage' => 'nullable|numeric|min:0|max:100',
            'contract_start' => 'nullable|date',
            'contract_end' => 'nullable|date|after_or_equal:contract_start',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $travelAgent->update($validated);

        return $this->redirectRoute('pms.travel-agents.index', 'Travel agent updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $travelAgent = TravelAgent::findOrFail($id);
        $this->authorize('delete', $travelAgent);
        $travelAgent->delete();

        return $this->redirectRoute('pms.travel-agents.index', 'Travel agent deleted successfully');
    }
}
