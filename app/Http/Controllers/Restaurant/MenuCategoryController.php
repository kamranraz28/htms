<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuCategoryRequest;
use App\Models\MenuCategory;
use App\Repositories\OutletRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class MenuCategoryController extends Controller
{
    public function __construct(protected OutletRepository $outletRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', MenuCategory::class);

        return $this->renderInertia('Restaurant/MenuCategories/Index', [
            'menuCategories' => MenuCategory::with('outlet')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', MenuCategory::class);

        return $this->renderInertia('Restaurant/MenuCategories/Create', [
            'outlets' => $this->outletRepo->all(),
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
        $this->authorize('update', $menuCategory);

        return $this->renderInertia('Restaurant/MenuCategories/Edit', [
            'menuCategory' => $menuCategory,
            'outlets' => $this->outletRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $menuCategory = MenuCategory::findOrFail($id);
        $this->authorize('update', $menuCategory);
        $validated = $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'property_id' => 'required|exists:properties,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $menuCategory->update($validated);

        return $this->redirectRoute('restaurant.menu-categories.index', 'Menu category updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $menuCategory = MenuCategory::findOrFail($id);
        $this->authorize('delete', $menuCategory);
        $menuCategory->delete();

        return $this->redirectRoute('restaurant.menu-categories.index', 'Menu category deleted successfully');
    }
}
