<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Repositories\InventoryItemRepository;
use App\Repositories\PropertyRepository;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class StockMovementController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected PropertyRepository $propertyRepo,
        protected InventoryItemRepository $itemRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', StockMovement::class);

        return $this->renderInertia('Inventory/StockMovements/Index', [
            'movements' => StockMovement::with('item', 'fromWarehouse', 'toWarehouse', 'createdBy')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', StockMovement::class);

        return $this->renderInertia('Inventory/StockMovements/Create', [
            'items' => $this->itemRepo->all(),
            'warehouses' => Warehouse::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', StockMovement::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'from_warehouse_id' => 'nullable|exists:warehouses,id',
            'to_warehouse_id' => 'nullable|exists:warehouses,id',
            'movement_type' => 'required|in:transfer,adjustment_in,adjustment_out,return,damage,write_off',
            'quantity' => 'required|numeric',
            'unit_cost' => 'nullable|numeric|min:0',
            'reason' => 'required|string',
            'reference_type' => 'nullable|string|max:100',
            'reference_id' => 'nullable|integer',
            'notes' => 'nullable|string',
        ]);

        $result = $this->inventoryService->recordStockMovement($validated);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function transfer(Request $request): RedirectResponse
    {
        $this->authorize('create', StockMovement::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'from_warehouse_id' => 'required|exists:warehouses,id',
            'to_warehouse_id' => 'required|exists:warehouses,id|different:from_warehouse_id',
            'quantity' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['movement_type'] = 'transfer';
        $validated['reason'] = 'Warehouse transfer';

        $result = $this->inventoryService->recordStockMovement($validated);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function adjust(Request $request): RedirectResponse
    {
        $this->authorize('create', StockMovement::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'new_quantity' => 'required|numeric|min:0',
            'reason' => 'required|string',
        ]);

        $result = $this->inventoryService->adjustStock(
            $validated['inventory_item_id'],
            $validated['warehouse_id'],
            $validated['new_quantity'],
            $validated['reason']
        );

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }
}
