<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePosOrderRequest;
use App\Models\PosOrder;
use App\Repositories\OutletRepository;
use App\Repositories\PosOrderRepository;
use App\Services\RestaurantService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class PosOrderController extends Controller
{
    public function __construct(
        protected PosOrderRepository $posOrderRepo,
        protected RestaurantService $restaurantService,
        protected OutletRepository $outletRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', PosOrder::class);

        return $this->renderInertia('Restaurant/PosOrders/Index', [
            'posOrders' => $this->posOrderRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', PosOrder::class);

        return $this->renderInertia('Restaurant/PosOrders/Create', [
            'outlets' => $this->outletRepo->all(),
        ]);
    }

    public function store(StorePosOrderRequest $request): RedirectResponse
    {
        $result = $this->restaurantService->createOrder($request->validated());

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('restaurant.pos-orders.show', 'Order created successfully', ['pos_order' => $result['data']['id']]);
    }

    public function show(int $id): Response
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('view', $posOrder);

        return $this->renderInertia('Restaurant/PosOrders/Show', [
            'posOrder' => $posOrder->load('outlet', 'table', 'guest', 'posOrderItems.menuItem', 'posPayments', 'kots'),
        ]);
    }

    public function edit(int $id): Response
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('update', $posOrder);

        return $this->renderInertia('Restaurant/PosOrders/Edit', [
            'posOrder' => $posOrder->load('posOrderItems'),
            'outlets' => $this->outletRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('update', $posOrder);
        $validated = $request->validate([
            'table_id' => 'nullable|exists:tables,id',
            'notes' => 'nullable|string',
        ]);

        $posOrder->update($validated);

        return $this->redirectRoute('restaurant.pos-orders.show', 'Order updated successfully', ['pos_order' => $id]);
    }

    public function processPayment(Request $request, int $id): RedirectResponse
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('update', $posOrder);
        $validated = $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $result = $this->restaurantService->processPayment($id, $validated);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function splitBill(Request $request, int $id): RedirectResponse
    {
        $this->authorize('update', PosOrder::class);
        $validated = $request->validate([
            'splits' => 'required|array|min:2',
            'splits.*.items' => 'required|array|min:1',
            'splits.*.items.*.id' => 'required|exists:pos_order_items,id',
        ]);

        $result = $this->restaurantService->splitBill($id, $validated['splits']);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function roomCharge(Request $request, int $id): RedirectResponse
    {
        $this->authorize('update', PosOrder::class);
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'amount' => 'required|numeric|min:0',
        ]);

        $result = $this->restaurantService->roomCharge($id, $validated);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function destroy(int $id): RedirectResponse
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('delete', $posOrder);
        $this->posOrderRepo->delete($id);

        return $this->redirectRoute('restaurant.pos-orders.index', 'Order deleted successfully');
    }
}
