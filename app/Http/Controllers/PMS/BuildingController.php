<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Repositories\BranchRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class BuildingController extends Controller
{
    public function __construct(
        protected PropertyRepository $propertyRepo,
        protected BranchRepository $branchRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Building::class);

        return $this->renderInertia('PMS/Buildings/Index', [
            'buildings' => Building::with('property', 'branch')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Building::class);

        return $this->renderInertia('PMS/Buildings/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Building::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:buildings,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'floors_count' => 'nullable|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        Building::create($validated);

        return $this->redirectRoute('pms.buildings.index', 'Building created successfully');
    }

    public function show(int $id): Response
    {
        $building = Building::with('property', 'branch', 'floors', 'rooms')->findOrFail($id);
        $this->authorize('view', $building);

        return $this->renderInertia('PMS/Buildings/Show', ['building' => $building]);
    }

    public function edit(int $id): Response
    {
        $building = Building::findOrFail($id);
        $this->authorize('update', $building);

        return $this->renderInertia('PMS/Buildings/Edit', [
            'building' => $building,
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $building = Building::findOrFail($id);
        $this->authorize('update', $building);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:buildings,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'floors_count' => 'nullable|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        $building->update($validated);

        return $this->redirectRoute('pms.buildings.index', 'Building updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $building = Building::findOrFail($id);
        $this->authorize('delete', $building);
        $building->delete();

        return $this->redirectRoute('pms.buildings.index', 'Building deleted successfully');
    }
}
