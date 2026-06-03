<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxSetting;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class TaxSettingController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', TaxSetting::class);

        return $this->renderInertia('Admin/TaxSettings/Index', [
            'taxSettings' => TaxSetting::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', TaxSetting::class);

        return $this->renderInertia('Admin/TaxSettings/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', TaxSetting::class);
        $validated = $request->validate([
            'property_id' => 'nullable|exists:properties,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
            'rate' => 'required|numeric|min:0|max:100',
            'type' => 'required|in:percentage,fixed',
            'is_compound' => 'boolean',
            'is_recoverable' => 'boolean',
            'applicable_on' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        TaxSetting::create($validated);

        return $this->redirectRoute('admin.tax-settings.index', 'Tax setting created successfully');
    }

    public function edit(int $id): Response
    {
        $this->authorize('update', TaxSetting::class);

        return $this->renderInertia('Admin/TaxSettings/Edit', [
            'taxSetting' => TaxSetting::findOrFail($id),
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->authorize('update', TaxSetting::class);
        $taxSetting = TaxSetting::findOrFail($id);
        $validated = $request->validate([
            'property_id' => 'nullable|exists:properties,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
            'rate' => 'required|numeric|min:0|max:100',
            'type' => 'required|in:percentage,fixed',
            'is_compound' => 'boolean',
            'is_recoverable' => 'boolean',
            'applicable_on' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $taxSetting->update($validated);

        return $this->redirectRoute('admin.tax-settings.index', 'Tax setting updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->authorize('delete', TaxSetting::class);
        TaxSetting::findOrFail($id)->delete();

        return $this->redirectRoute('admin.tax-settings.index', 'Tax setting deleted successfully');
    }
}
