<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\GoodsReceivedNote;
use App\Models\PurchaseOrder;
use App\Repositories\PropertyRepository;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class GoodsReceivedNoteController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', GoodsReceivedNote::class);

        return $this->renderInertia('Inventory/GRNs/Index', [
            'grns' => GoodsReceivedNote::with('purchaseOrder.vendor', 'property', 'createdBy')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(Request $request): Response
    {
        $this->authorize('create', GoodsReceivedNote::class);

        $purchaseOrder = null;
        if ($request->filled('purchase_order_id')) {
            $purchaseOrder = PurchaseOrder::with('items.inventoryItem', 'vendor')->findOrFail($request->purchase_order_id);
        }

        return $this->renderInertia('Inventory/GRNs/Create', [
            'purchaseOrders' => PurchaseOrder::whereIn('status', ['approved', 'partial'])->with('vendor')->get(),
            'selectedPO' => $purchaseOrder,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', GoodsReceivedNote::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'received_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.purchase_order_item_id' => 'required|exists:purchase_order_items,id',
            'items.*.inventory_item_id' => 'required|exists:inventory_items,id',
            'items.*.received_quantity' => 'required|numeric|min:0',
            'items.*.unit_cost' => 'nullable|numeric|min:0',
            'items.*.notes' => 'nullable|string',
        ]);

        $result = $this->inventoryService->createGRN($validated);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function show(int $id): Response
    {
        $grn = GoodsReceivedNote::with('purchaseOrder.vendor', 'items.inventoryItem', 'property', 'createdBy')->findOrFail($id);
        $this->authorize('view', $grn);

        return $this->renderInertia('Inventory/GRNs/Show', ['grn' => $grn]);
    }
}
