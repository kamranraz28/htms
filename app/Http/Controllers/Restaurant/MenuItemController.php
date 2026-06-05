<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Outlet;
use App\Repositories\MenuItemRepository;
use App\Repositories\OutletRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class MenuItemController extends Controller
{
    public function __construct(
        protected MenuItemRepository $menuItemRepo,
        protected OutletRepository $outletRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-menu');

        return $this->renderInertia('Restaurant/MenuItems/Index', [
            'items' => MenuItem::with('outlet', 'menuCategory')->orderBy('created_at', 'desc')->get(),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-menu');

        return $this->renderInertia('Restaurant/MenuItems/Create', [
            'outlets' => $this->outletRepo->all(),
            'categories' => MenuCategory::orderBy('name')->get(),
        ]);
    }

    public function store(StoreMenuItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->normalizeMenuItemData($data);
        $this->menuItemRepo->create($data);

        return $this->redirectRoute('restaurant.menu-items.index', 'Menu item created successfully');
    }

    public function show(int $id): Response
    {
        $menuItem = $this->menuItemRepo->findOrFail($id);
        $this->authorize('manage-menu');

        return $this->renderInertia('Restaurant/MenuItems/Show', [
            'menuItem' => $menuItem->load('outlet', 'menuCategory', 'modifiers', 'recipes'),
        ]);
    }

    public function edit(int $id): Response
    {
        $menuItem = $this->menuItemRepo->findOrFail($id);
        $this->authorize('manage-menu');

        return $this->renderInertia('Restaurant/MenuItems/Edit', [
            'menuItem' => $menuItem,
            'outlets' => $this->outletRepo->all(),
            'categories' => MenuCategory::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $menuItem = $this->menuItemRepo->findOrFail($id);
        $this->authorize('manage-menu');
        $validated = $request->validate([
            'outlet_id' => 'nullable|exists:outlets,id',
            'category_id' => 'required|exists:menu_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'ingredients' => 'nullable|string',
            'is_vegetarian' => 'boolean',
            'is_available' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated = $this->normalizeMenuItemData($validated);
        $this->menuItemRepo->update($id, $validated);

        return $this->redirectRoute('restaurant.menu-items.index', 'Menu item updated successfully');
    }

    private function normalizeMenuItemData(array $data): array
    {
        if (isset($data['cost']) && !isset($data['cost_price'])) {
            $data['cost_price'] = $data['cost'];
        }
        unset($data['cost'], $data['unit']);

        if (isset($data['outlet_id'])) {
            $outlet = Outlet::find($data['outlet_id']);
            $data['property_id'] = $outlet?->property_id;
            $data['outlet_id'] = $outlet?->id;
        }

        if (isset($data['ingredients']) && is_string($data['ingredients'])) {
            $data['ingredients'] = array_map('trim', explode(',', $data['ingredients']));
        }

        return $data;
    }

    public function destroy(int $id): RedirectResponse
    {
        $menuItem = $this->menuItemRepo->findOrFail($id);
        $this->authorize('manage-menu');
        $this->menuItemRepo->delete($id);

        return $this->redirectRoute('restaurant.menu-items.index', 'Menu item deleted successfully');
    }

    public function toggleAvailability(int $id): RedirectResponse
    {
        $menuItem = $this->menuItemRepo->findOrFail($id);
        $this->authorize('manage-menu');
        $menuItem->update(['is_available' => !$menuItem->is_available]);

        return $this->redirectBack('Availability toggled');
    }
}
