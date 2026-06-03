<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Repositories\OutletRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class OutletController extends Controller
{
    public function __construct(
        protected OutletRepository $outletRepo,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Outlet::class);

        return $this->renderInertia('Restaurant/Outlets/Index', [
            'outlets' => $this->outletRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Outlet::class);

        return $this->renderInertia('Restaurant/Outlets/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Outlet::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:outlets,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'outlet_type' => 'required|in:restaurant,bar,cafe,lounge,banquet,room_service,pool_bar,other',
            'capacity' => 'nullable|integer|min:1',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'location' => 'nullable|string|max:255',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'service_charge_percentage' => 'nullable|numeric|min:0|max:100',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $this->outletRepo->create($validated);

        return $this->redirectRoute('restaurant.outlets.index', 'Outlet created successfully');
    }

    public function show(int $id): Response
    {
        $outlet = $this->outletRepo->findOrFail($id);
        $this->authorize('view', $outlet);

        return $this->renderInertia('Restaurant/Outlets/Show', [
            'outlet' => $outlet->load('property', 'menuCategories.menuItems', 'tables'),
        ]);
    }

    public function edit(int $id): Response
    {
        $outlet = $this->outletRepo->findOrFail($id);
        $this->authorize('update', $outlet);

        return $this->renderInertia('Restaurant/Outlets/Edit', [
            'outlet' => $outlet,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $outlet = $this->outletRepo->findOrFail($id);
        $this->authorize('update', $outlet);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:outlets,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'outlet_type' => 'required|in:restaurant,bar,cafe,lounge,banquet,room_service,pool_bar,other',
            'capacity' => 'nullable|integer|min:1',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'location' => 'nullable|string|max:255',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'service_charge_percentage' => 'nullable|numeric|min:0|max:100',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $this->outletRepo->update($id, $validated);

        return $this->redirectRoute('restaurant.outlets.index', 'Outlet updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $outlet = $this->outletRepo->findOrFail($id);
        $this->authorize('delete', $outlet);
        $this->outletRepo->delete($id);

        return $this->redirectRoute('restaurant.outlets.index', 'Outlet deleted successfully');
    }
}
