<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Repositories\BranchRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class WarehouseController extends Controller
{
    public function __construct(
        protected PropertyRepository $propertyRepo,
        protected BranchRepository $branchRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Warehouse::class);

        return $this->renderInertia('Inventory/Warehouses/Index', [
            'warehouses' => Warehouse::with('property', 'branch')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Warehouse::class);

        return $this->renderInertia('Inventory/Warehouses/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Warehouse::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:warehouses,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:500',
            'capacity' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        Warehouse::create($validated);

        return $this->redirectRoute('inventory.warehouses.index', 'Warehouse created successfully');
    }

    public function edit(int $id): Response
    {
        $warehouse = Warehouse::findOrFail($id);
        $this->authorize('update', $warehouse);

        return $this->renderInertia('Inventory/Warehouses/Edit', [
            'warehouse' => $warehouse,
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $warehouse = Warehouse::findOrFail($id);
        $this->authorize('update', $warehouse);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:warehouses,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:500',
            'capacity' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $warehouse->update($validated);

        return $this->redirectRoute('inventory.warehouses.index', 'Warehouse updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $warehouse = Warehouse::findOrFail($id);
        $this->authorize('delete', $warehouse);
        $warehouse->delete();

        return $this->redirectRoute('inventory.warehouses.index', 'Warehouse deleted successfully');
    }
}
