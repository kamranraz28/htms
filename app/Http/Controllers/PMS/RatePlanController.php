<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\RatePlan;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class RatePlanController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', RatePlan::class);

        return $this->renderInertia('PMS/RatePlans/Index', [
            'ratePlans' => RatePlan::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', RatePlan::class);

        return $this->renderInertia('PMS/RatePlans/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', RatePlan::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:rate_plans,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rate_type' => 'required|in:standard,weekend,holiday,seasonal,corporate',
            'base_price' => 'required|numeric|min:0',
            'weekend_price' => 'nullable|numeric|min:0',
            'holiday_price' => 'nullable|numeric|min:0',
            'extra_adult_price' => 'nullable|numeric|min:0',
            'extra_child_price' => 'nullable|numeric|min:0',
            'cancellation_policy' => 'nullable|string',
            'min_nights' => 'nullable|integer|min:1',
            'max_nights' => 'nullable|integer|min:1',
            'is_refundable' => 'boolean',
            'is_commissionable' => 'boolean',
            'commission_percentage' => 'nullable|numeric|min:0|max:100',
            'restrictions' => 'nullable|array',
            'status' => 'required|in:active,inactive',
        ]);

        RatePlan::create($validated);

        return $this->redirectRoute('pms.rate-plans.index', 'Rate plan created successfully');
    }

    public function show(int $id): Response
    {
        $ratePlan = RatePlan::with('property')->findOrFail($id);
        $this->authorize('view', $ratePlan);

        return $this->renderInertia('PMS/RatePlans/Show', ['ratePlan' => $ratePlan]);
    }

    public function edit(int $id): Response
    {
        $ratePlan = RatePlan::findOrFail($id);
        $this->authorize('update', $ratePlan);

        return $this->renderInertia('PMS/RatePlans/Edit', [
            'ratePlan' => $ratePlan,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $ratePlan = RatePlan::findOrFail($id);
        $this->authorize('update', $ratePlan);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:rate_plans,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rate_type' => 'required|in:standard,weekend,holiday,seasonal,corporate',
            'base_price' => 'required|numeric|min:0',
            'weekend_price' => 'nullable|numeric|min:0',
            'holiday_price' => 'nullable|numeric|min:0',
            'extra_adult_price' => 'nullable|numeric|min:0',
            'extra_child_price' => 'nullable|numeric|min:0',
            'cancellation_policy' => 'nullable|string',
            'min_nights' => 'nullable|integer|min:1',
            'max_nights' => 'nullable|integer|min:1',
            'is_refundable' => 'boolean',
            'is_commissionable' => 'boolean',
            'commission_percentage' => 'nullable|numeric|min:0|max:100',
            'restrictions' => 'nullable|array',
            'status' => 'required|in:active,inactive',
        ]);

        $ratePlan->update($validated);

        return $this->redirectRoute('pms.rate-plans.index', 'Rate plan updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $ratePlan = RatePlan::findOrFail($id);
        $this->authorize('delete', $ratePlan);
        $ratePlan->delete();

        return $this->redirectRoute('pms.rate-plans.index', 'Rate plan deleted successfully');
    }
}
