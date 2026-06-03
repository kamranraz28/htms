<?php

namespace App\Http\Controllers\Housekeeping;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingInspection;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class HousekeepingInspectionController extends Controller
{
    public function index(): Response
    {
        $this->authorize('manage-housekeeping');

        return $this->renderInertia('Housekeeping/Inspections/Index', [
            'inspections' => HousekeepingInspection::with('room', 'inspector')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-housekeeping');

        return $this->renderInertia('Housekeeping/Inspections/Create', [
            'rooms' => Room::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-housekeeping');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'room_id' => 'required|exists:rooms,id',
            'inspection_score' => 'required|integer|min:1|max:10',
            'cleanliness_score' => 'required|integer|min:1|max:10',
            'maintenance_score' => 'required|integer|min:1|max:10',
            'linen_score' => 'required|integer|min:1|max:10',
            'amenities_score' => 'required|integer|min:1|max:10',
            'remarks' => 'nullable|string',
            'is_passed' => 'required|boolean',
            'action_required' => 'nullable|string',
        ]);

        $validated['inspected_by'] = auth()->id();
        $validated['inspection_date'] = now();

        HousekeepingInspection::create($validated);

        return $this->redirectRoute('housekeeping.inspections.index', 'Inspection created successfully');
    }

    public function show(int $id): Response
    {
        $inspection = HousekeepingInspection::with('room', 'inspector')->findOrFail($id);
        $this->authorize('manage-housekeeping');

        return $this->renderInertia('Housekeeping/Inspections/Show', ['inspection' => $inspection]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $inspection = HousekeepingInspection::findOrFail($id);
        $this->authorize('manage-housekeeping');
        $inspection->delete();

        return $this->redirectRoute('housekeeping.inspections.index', 'Inspection deleted successfully');
    }
}
