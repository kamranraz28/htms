<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\PurchaseRequisition;
use App\Repositories\DepartmentRepository;
use App\Repositories\InventoryItemRepository;
use App\Repositories\PropertyRepository;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class PurchaseRequisitionController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected PropertyRepository $propertyRepo,
        protected InventoryItemRepository $itemRepo,
        protected DepartmentRepository $deptRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', PurchaseRequisition::class);

        return $this->renderInertia('Inventory/Requisitions/Index', [
            'requisitions' => PurchaseRequisition::with('property', 'department', 'createdBy')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', PurchaseRequisition::class);

        return $this->renderInertia('Inventory/Requisitions/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'items' => $this->itemRepo->all(),
            'departments' => $this->deptRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', PurchaseRequisition::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'department_id' => 'required|exists:departments,id',
            'required_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.inventory_item_id' => 'required|exists:inventory_items,id',
            'items.*.quantity' => 'required|numeric|min:0',
            'items.*.notes' => 'nullable|string',
        ]);

        $result = $this->inventoryService->createRequisition($validated);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function show(int $id): Response
    {
        $requisition = PurchaseRequisition::with('property', 'department', 'items.inventoryItem', 'createdBy', 'purchaseOrders')->findOrFail($id);
        $this->authorize('view', $requisition);

        return $this->renderInertia('Inventory/Requisitions/Show', ['requisition' => $requisition]);
    }

    public function approve(int $id): RedirectResponse
    {
        $requisition = PurchaseRequisition::findOrFail($id);
        $this->authorize('approve', $requisition);

        $result = $this->inventoryService->approveRequisition($id);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $requisition = PurchaseRequisition::findOrFail($id);
        $this->authorize('approve', $requisition);
        $validated = $request->validate(['rejection_reason' => 'required|string']);

        $requisition->update(['status' => 'rejected', 'rejection_reason' => $validated['rejection_reason']]);

        return $this->redirectBack('Requisition rejected');
    }

    public function destroy(int $id): RedirectResponse
    {
        $requisition = PurchaseRequisition::findOrFail($id);
        $this->authorize('delete', $requisition);
        $requisition->delete();

        return $this->redirectRoute('inventory.requisitions.index', 'Requisition deleted');
    }
}
