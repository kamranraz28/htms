<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\FixedAsset;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class FixedAssetController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', FixedAsset::class);

        return $this->renderInertia('Accounting/FixedAssets/Index', [
            'assets' => FixedAsset::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', FixedAsset::class);

        return $this->renderInertia('Accounting/FixedAssets/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', FixedAsset::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:fixed_assets,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:building,furniture,equipment,vehicle,computer,land,leasehold,other',
            'purchase_date' => 'required|date',
            'purchase_cost' => 'required|numeric|min:0',
            'salvage_value' => 'nullable|numeric|min:0',
            'useful_life_years' => 'required|integer|min:1',
            'depreciation_method' => 'required|in:straight_line,declining_balance,sum_of_years_digits,units_of_production',
            'current_value' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'asset_tag' => 'nullable|string|max:100',
            'status' => 'required|in:active,disposed,sold,under_maintenance',
        ]);

        FixedAsset::create($validated);

        return $this->redirectRoute('accounting.fixed-assets.index', 'Fixed asset created successfully');
    }

    public function edit(int $id): Response
    {
        $asset = FixedAsset::findOrFail($id);
        $this->authorize('update', $asset);

        return $this->renderInertia('Accounting/FixedAssets/Edit', [
            'asset' => $asset,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $asset = FixedAsset::findOrFail($id);
        $this->authorize('update', $asset);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:fixed_assets,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:building,furniture,equipment,vehicle,computer,land,leasehold,other',
            'purchase_date' => 'required|date',
            'purchase_cost' => 'required|numeric|min:0',
            'salvage_value' => 'nullable|numeric|min:0',
            'useful_life_years' => 'required|integer|min:1',
            'depreciation_method' => 'required|in:straight_line,declining_balance,sum_of_years_digits,units_of_production',
            'current_value' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'asset_tag' => 'nullable|string|max:100',
            'status' => 'required|in:active,disposed,sold,under_maintenance',
        ]);

        $asset->update($validated);

        return $this->redirectRoute('accounting.fixed-assets.index', 'Fixed asset updated successfully');
    }

    public function calculateDepreciation(int $id): \Illuminate\Http\JsonResponse
    {
        $asset = FixedAsset::findOrFail($id);
        $this->authorize('view', $asset);

        $annualDepreciation = $asset->purchase_cost - $asset->salvage_value;
        $monthlyDepreciation = $asset->useful_life_years > 0 ? $annualDepreciation / ($asset->useful_life_years * 12) : 0;

        return response()->json([
            'annual_depreciation' => round($annualDepreciation, 2),
            'monthly_depreciation' => round($monthlyDepreciation, 2),
            'current_value' => $asset->current_value,
            'remaining_value' => $asset->current_value - $annualDepreciation,
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $asset = FixedAsset::findOrFail($id);
        $this->authorize('delete', $asset);
        $asset->delete();

        return $this->redirectRoute('accounting.fixed-assets.index', 'Fixed asset deleted successfully');
    }
}
