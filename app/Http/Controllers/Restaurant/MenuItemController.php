<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Models\MenuItem;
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
        $this->authorize('viewAny', MenuItem::class);

        return $this->renderInertia('Restaurant/MenuItems/Index', [
            'menuItems' => $this->menuItemRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', MenuItem::class);

        return $this->renderInertia('Restaurant/MenuItems/Create', [
            'outlets' => $this->outletRepo->all(),
        ]);
    }

    public function store(StoreMenuItemRequest $request): RedirectResponse
    {
        $this->menuItemRepo->create($request->validated());

        return $this->redirectRoute('restaurant.menu-items.index', 'Menu item created successfully');
    }

    public function show(int $id): Response
    {
        $menuItem = $this->menuItemRepo->findOrFail($id);
        $this->authorize('view', $menuItem);

        return $this->renderInertia('Restaurant/MenuItems/Show', [
            'menuItem' => $menuItem->load('outlet', 'menuCategory', 'modifiers', 'recipes'),
        ]);
    }

    public function edit(int $id): Response
    {
        $menuItem = $this->menuItemRepo->findOrFail($id);
        $this->authorize('update', $menuItem);

        return $this->renderInertia('Restaurant/MenuItems/Edit', [
            'menuItem' => $menuItem,
            'outlets' => $this->outletRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $menuItem = $this->menuItemRepo->findOrFail($id);
        $this->authorize('update', $menuItem);
        $validated = $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'menu_category_id' => 'nullable|exists:menu_categories,id',
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:menu_items,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'is_taxable' => 'boolean',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'allergen_info' => 'nullable|array',
            'ingredients' => 'nullable|array',
            'nutritional_info' => 'nullable|array',
            'preparation_time' => 'nullable|integer|min:0',
            'image' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $this->menuItemRepo->update($id, $validated);

        return $this->redirectRoute('restaurant.menu-items.index', 'Menu item updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $menuItem = $this->menuItemRepo->findOrFail($id);
        $this->authorize('delete', $menuItem);
        $this->menuItemRepo->delete($id);

        return $this->redirectRoute('restaurant.menu-items.index', 'Menu item deleted successfully');
    }

    public function toggleAvailability(int $id): RedirectResponse
    {
        $menuItem = $this->menuItemRepo->findOrFail($id);
        $this->authorize('update', $menuItem);
        $menuItem->update(['is_available' => !$menuItem->is_available]);

        return $this->redirectBack('Availability toggled');
    }
}
