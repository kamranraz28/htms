<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Repositories\InventoryItemRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class InventoryItemController extends Controller
{
    public function __construct(
        protected InventoryItemRepository $itemRepo,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', InventoryItem::class);

        return $this->renderInertia('Inventory/Items/Index', [
            'items' => $this->itemRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', InventoryItem::class);

        return $this->renderInertia('Inventory/Items/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', InventoryItem::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'inventory_category_id' => 'nullable|exists:inventory_categories,id',
            'code' => 'required|string|max:50|unique:inventory_items,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit_of_measure' => 'required|string|max:50',
            'unit_cost' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'reorder_level' => 'nullable|numeric|min:0',
            'current_stock' => 'nullable|numeric|min:0',
            'minimum_stock' => 'nullable|numeric|min:0',
            'maximum_stock' => 'nullable|numeric|min:0',
            'is_stockable' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $this->itemRepo->create($validated);

        return $this->redirectRoute('inventory.items.index', 'Inventory item created successfully');
    }

    public function show(int $id): Response
    {
        $item = $this->itemRepo->findOrFail($id);
        $this->authorize('view', $item);

        return $this->renderInertia('Inventory/Items/Show', [
            'item' => $item->load('property', 'inventoryCategory', 'inventoryStocks.warehouse'),
        ]);
    }

    public function edit(int $id): Response
    {
        $item = $this->itemRepo->findOrFail($id);
        $this->authorize('update', $item);

        return $this->renderInertia('Inventory/Items/Edit', [
            'item' => $item,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = $this->itemRepo->findOrFail($id);
        $this->authorize('update', $item);
        $validated = $request->validate([
            'inventory_category_id' => 'nullable|exists:inventory_categories,id',
            'code' => 'required|string|max:50|unique:inventory_items,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit_of_measure' => 'required|string|max:50',
            'unit_cost' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'reorder_level' => 'nullable|numeric|min:0',
            'minimum_stock' => 'nullable|numeric|min:0',
            'maximum_stock' => 'nullable|numeric|min:0',
            'is_stockable' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $this->itemRepo->update($id, $validated);

        return $this->redirectRoute('inventory.items.index', 'Item updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = $this->itemRepo->findOrFail($id);
        $this->authorize('delete', $item);
        $this->itemRepo->delete($id);

        return $this->redirectRoute('inventory.items.index', 'Item deleted successfully');
    }
}
