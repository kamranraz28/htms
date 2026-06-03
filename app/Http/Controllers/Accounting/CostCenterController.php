<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\CostCenter;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class CostCenterController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', CostCenter::class);

        return $this->renderInertia('Accounting/CostCenters/Index', [
            'costCenters' => CostCenter::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', CostCenter::class);

        return $this->renderInertia('Accounting/CostCenters/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', CostCenter::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:cost_centers,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        CostCenter::create($validated);

        return $this->redirectRoute('accounting.cost-centers.index', 'Cost center created successfully');
    }

    public function edit(int $id): Response
    {
        $costCenter = CostCenter::findOrFail($id);
        $this->authorize('update', $costCenter);

        return $this->renderInertia('Accounting/CostCenters/Edit', [
            'costCenter' => $costCenter,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $costCenter = CostCenter::findOrFail($id);
        $this->authorize('update', $costCenter);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:cost_centers,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $costCenter->update($validated);

        return $this->redirectRoute('accounting.cost-centers.index', 'Cost center updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $costCenter = CostCenter::findOrFail($id);
        $this->authorize('delete', $costCenter);
        $costCenter->delete();

        return $this->redirectRoute('accounting.cost-centers.index', 'Cost center deleted successfully');
    }
}
