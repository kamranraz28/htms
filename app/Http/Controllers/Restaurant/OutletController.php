<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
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
        $this->authorize('manage-outlets');

        return $this->renderInertia('Restaurant/Outlets/Index', [
            'outlets' => $this->outletRepo->paginate($this->getPerPage(), orderBy: ['created_at' => 'desc']),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-outlets');

        return $this->renderInertia('Restaurant/Outlets/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-outlets');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'type' => 'required|in:restaurant,bar,cafe,lounge,banquet,room_service,pool_bar,other',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'floor' => 'nullable|string|max:50',
            'capacity' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $this->outletRepo->create($validated);

        return $this->redirectRoute('restaurant.outlets.index', 'Outlet created successfully');
    }

    public function show(int $id): Response
    {
        $outlet = $this->outletRepo->findOrFail($id);
        $this->authorize('manage-outlets');

        return $this->renderInertia('Restaurant/Outlets/Show', [
            'outlet' => $outlet->load('property', 'menuCategories.menuItems', 'tables'),
        ]);
    }

    public function edit(int $id): Response
    {
        $outlet = $this->outletRepo->findOrFail($id);
        $this->authorize('manage-outlets');

        return $this->renderInertia('Restaurant/Outlets/Edit', [
            'outlet' => $outlet,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $outlet = $this->outletRepo->findOrFail($id);
        $this->authorize('manage-outlets');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:outlets,code,' . $id,
            'type' => 'required|in:restaurant,bar,cafe,lounge,banquet,room_service,pool_bar,other',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'floor' => 'nullable|string|max:50',
            'capacity' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $this->outletRepo->update($id, $validated);

        return $this->redirectRoute('restaurant.outlets.index', 'Outlet updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $outlet = $this->outletRepo->findOrFail($id);
        $this->authorize('manage-outlets');
        $this->outletRepo->delete($id);

        return $this->redirectRoute('restaurant.outlets.index', 'Outlet deleted successfully');
    }
}
