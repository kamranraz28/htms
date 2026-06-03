<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\Floor;
use App\Repositories\BranchRepository;
use App\Repositories\BuildingRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class FloorController extends Controller
{
    public function __construct(
        protected PropertyRepository $propertyRepo,
        protected BranchRepository $branchRepo,
        protected BuildingRepository $buildingRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Floor::class);

        return $this->renderInertia('PMS/Floors/Index', [
            'floors' => Floor::with('property', 'building')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Floor::class);

        return $this->renderInertia('PMS/Floors/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
            'buildings' => $this->buildingRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Floor::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'building_id' => 'required|exists:buildings,id',
            'floor_number' => 'required|integer|min:-5|max:200',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rooms_count' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        Floor::create($validated);

        return $this->redirectRoute('pms.floors.index', 'Floor created successfully');
    }

    public function edit(int $id): Response
    {
        $floor = Floor::findOrFail($id);
        $this->authorize('update', $floor);

        return $this->renderInertia('PMS/Floors/Edit', [
            'floor' => $floor,
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
            'buildings' => $this->buildingRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $floor = Floor::findOrFail($id);
        $this->authorize('update', $floor);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'building_id' => 'required|exists:buildings,id',
            'floor_number' => 'required|integer|min:-5|max:200',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rooms_count' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $floor->update($validated);

        return $this->redirectRoute('pms.floors.index', 'Floor updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $floor = Floor::findOrFail($id);
        $this->authorize('delete', $floor);
        $floor->delete();

        return $this->redirectRoute('pms.floors.index', 'Floor deleted successfully');
    }
}
