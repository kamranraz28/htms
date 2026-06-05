<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Repositories\MenuItemRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class RecipeController extends Controller
{
    public function __construct(protected MenuItemRepository $menuItemRepo) {}

    public function index(): Response
    {
        $this->authorize('manage-recipes');

        return $this->renderInertia('Restaurant/Recipes/Index', [
            'recipes' => Recipe::with('menuItem', 'ingredients.inventoryItem')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-recipes');

        return $this->renderInertia('Restaurant/Recipes/Create', [
            'menuItems' => $this->menuItemRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-recipes');
        $validated = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'yield_qty' => 'required|integer|min:1',
            'yield_unit' => 'required|string|max:50',
            'preparation_time' => 'nullable|integer|min:1',
            'cooking_time' => 'nullable|integer|min:1',
            'instructions' => 'nullable|string',
            'total_cost' => 'required|numeric|min:0',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.inventory_item_id' => 'required|exists:inventory_items,id',
            'ingredients.*.quantity' => 'required|numeric|min:0',
            'ingredients.*.unit' => 'required|string|max:50',
        ]);

        $recipe = Recipe::create([
            'menu_item_id' => $validated['menu_item_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'yield_qty' => $validated['yield_qty'],
            'yield_unit' => $validated['yield_unit'],
            'preparation_time' => $validated['preparation_time'] ?? null,
            'cooking_time' => $validated['cooking_time'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
            'total_cost' => $validated['total_cost'],
        ]);

        foreach ($validated['ingredients'] as $ingredient) {
            $recipe->ingredients()->create($ingredient);
        }

        return $this->redirectRoute('restaurant.recipes.index', 'Recipe created successfully');
    }

    public function show(int $id): Response
    {
        $recipe = Recipe::with('menuItem', 'ingredients.inventoryItem')->findOrFail($id);
        $this->authorize('manage-recipes');

        return $this->renderInertia('Restaurant/Recipes/Show', [
            'recipe' => $recipe,
            'costPerUnit' => $recipe->yield_qty > 0 ? $recipe->total_cost / $recipe->yield_qty : 0,
        ]);
    }

    public function edit(int $id): Response
    {
        $recipe = Recipe::with('ingredients')->findOrFail($id);
        $this->authorize('manage-recipes');

        return $this->renderInertia('Restaurant/Recipes/Edit', [
            'recipe' => $recipe,
            'menuItems' => $this->menuItemRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $recipe = Recipe::findOrFail($id);
        $this->authorize('manage-recipes');
        $validated = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'yield_qty' => 'required|integer|min:1',
            'yield_unit' => 'required|string|max:50',
            'preparation_time' => 'nullable|integer|min:1',
            'cooking_time' => 'nullable|integer|min:1',
            'instructions' => 'nullable|string',
            'total_cost' => 'required|numeric|min:0',
        ]);

        $recipe->update($validated);

        return $this->redirectRoute('restaurant.recipes.index', 'Recipe updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $recipe = Recipe::findOrFail($id);
        $this->authorize('manage-recipes');
        $recipe->delete();

        return $this->redirectRoute('restaurant.recipes.index', 'Recipe deleted successfully');
    }
}
