<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuCategoryRequest;
use App\Models\MenuCategory;
use App\Repositories\OutletRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class MenuCategoryController extends Controller
{
    public function __construct(
        protected OutletRepository $outletRepo,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-menu');

        return $this->renderInertia('Restaurant/MenuCategories/Index', [
            'categories' => MenuCategory::with('outlet')->withCount('menuItems')->orderBy('created_at', 'desc')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-menu');

        return $this->renderInertia('Restaurant/MenuCategories/Create', [
            'outlets' => $this->outletRepo->all(),
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(StoreMenuCategoryRequest $request): RedirectResponse
    {
        MenuCategory::create($request->validated());

        return $this->redirectRoute('restaurant.menu-categories.index', 'Menu category created successfully');
    }

    public function edit(int $id): Response
    {
        $menuCategory = MenuCategory::findOrFail($id);
        $this->authorize('manage-menu');

        return $this->renderInertia('Restaurant/MenuCategories/Edit', [
            'menuCategory' => $menuCategory,
            'outlets' => $this->outletRepo->all(),
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $menuCategory = MenuCategory::findOrFail($id);
        $this->authorize('manage-menu');
        $validated = $request->validate([
            'outlet_id' => 'nullable|exists:outlets,id',
            'property_id' => 'nullable|exists:properties,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $menuCategory->update($validated);

        return $this->redirectRoute('restaurant.menu-categories.index', 'Menu category updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $menuCategory = MenuCategory::findOrFail($id);
        $this->authorize('manage-menu');
        $menuCategory->delete();

        return $this->redirectRoute('restaurant.menu-categories.index', 'Menu category deleted successfully');
    }
}
