<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseOrderRequest;
use App\Models\PurchaseOrder;
use App\Repositories\PurchaseOrderRepository;
use App\Repositories\VendorRepository;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class PurchaseOrderController extends Controller
{
    public function __construct(
        protected PurchaseOrderRepository $poRepo,
        protected InventoryService $inventoryService,
        protected VendorRepository $vendorRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', PurchaseOrder::class);

        return $this->renderInertia('Inventory/PurchaseOrders/Index', [
            'purchaseOrders' => $this->poRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', PurchaseOrder::class);

        return $this->renderInertia('Inventory/PurchaseOrders/Create', [
            'vendors' => $this->vendorRepo->all(),
        ]);
    }

    public function store(StorePurchaseOrderRequest $request): RedirectResponse
    {
        $result = $this->inventoryService->createPurchaseOrder($request->validated());

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('inventory.purchase-orders.show', 'Purchase order created successfully', ['purchase_order' => $result['data']['id']]);
    }

    public function show(int $id): Response
    {
        $po = $this->poRepo->findOrFail($id);
        $this->authorize('view', $po);

        return $this->renderInertia('Inventory/PurchaseOrders/Show', [
            'purchaseOrder' => $po->load('vendor', 'property', 'items.inventoryItem', 'goodsReceivedNotes'),
        ]);
    }

    public function edit(int $id): Response
    {
        $po = $this->poRepo->findOrFail($id);
        $this->authorize('update', $po);

        return $this->renderInertia('Inventory/PurchaseOrders/Edit', [
            'purchaseOrder' => $po->load('items'),
            'vendors' => $this->vendorRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $po = $this->poRepo->findOrFail($id);
        $this->authorize('update', $po);
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'expected_delivery_date' => 'nullable|date',
            'payment_terms' => 'nullable|string|max:255',
            'shipping_address' => 'nullable|string',
            'notes' => 'nullable|string',
            'terms_conditions' => 'nullable|string',
            'status' => 'required|in:draft,pending,approved,sent,partial,received,cancelled',
        ]);

        $this->poRepo->update($id, $validated);

        return $this->redirectRoute('inventory.purchase-orders.index', 'Purchase order updated');
    }

    public function receive(int $id, Request $request): RedirectResponse
    {
        $po = $this->poRepo->findOrFail($id);
        $this->authorize('update', $po);
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.purchase_order_item_id' => 'required|exists:purchase_order_items,id',
            'items.*.received_quantity' => 'required|numeric|min:0',
            'items.*.notes' => 'nullable|string',
        ]);

        $result = $this->inventoryService->receivePurchaseOrder($id, $validated['items']);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function destroy(int $id): RedirectResponse
    {
        $po = $this->poRepo->findOrFail($id);
        $this->authorize('delete', $po);
        $this->poRepo->delete($id);

        return $this->redirectRoute('inventory.purchase-orders.index', 'Purchase order deleted');
    }

    public function approve(int $id): RedirectResponse
    {
        $po = $this->poRepo->findOrFail($id);
        $this->authorize('approve', $po);
        $po->update(['status' => 'approved']);

        return $this->redirectBack('Purchase order approved');
    }
}
