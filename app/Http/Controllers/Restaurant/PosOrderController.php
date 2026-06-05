<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePosOrderRequest;
use App\Models\MenuItem;
use App\Models\Outlet;
use App\Models\Table;
use App\Repositories\PosOrderRepository;
use App\Repositories\OutletRepository;
use App\Services\RestaurantService;
use Dompdf\Dompdf;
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
        $this->authorize('process-pos-orders');

        return $this->renderInertia('Restaurant/PosOrders/Index', [
            'orders' => $this->posOrderRepo->paginate($this->getPerPage(), with: ['outlet', 'table', 'posOrderItems'], orderBy: ['created_at' => 'desc']),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('process-pos-orders');

        return $this->renderInertia('Restaurant/PosOrders/Create', [
            'outlets' => $this->outletRepo->all(),
            'tables' => Table::orderBy('table_number')->get(),
            'menuItems' => MenuItem::with('menuCategory')->where('is_available', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StorePosOrderRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['subtotal'] = $data['total'];
        $data['order_type'] = $data['table_id'] ? 'dine_in' : 'takeaway';

        foreach ($data['items'] as &$item) {
            $item['unit_price'] = $item['price'];
            unset($item['price'], $item['name'], $item['total']);
        }

        $result = $this->restaurantService->createOrder($data);

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('restaurant.pos-orders.show', 'Order created successfully', 'success', ['pos_order' => $result['data']['id']]);
    }

    public function show(int $id): Response
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('process-pos-orders');

        return $this->renderInertia('Restaurant/PosOrders/Show', [
            'order' => $posOrder->load('outlet', 'table', 'guest', 'posOrderItems.menuItem', 'posPayments'),
        ]);
    }

    public function edit(int $id): Response
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('process-pos-orders');

        return $this->renderInertia('Restaurant/PosOrders/Edit', [
            'posOrder' => $posOrder->load('posOrderItems'),
            'outlets' => $this->outletRepo->all(),
            'tables' => Table::orderBy('table_number')->get(),
            'menuItems' => MenuItem::with('menuCategory')->where('is_available', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('process-pos-orders');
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
        $this->authorize('process-pos-orders');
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
        $this->authorize('process-pos-orders');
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
        $this->authorize('process-pos-orders');
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'amount' => 'required|numeric|min:0',
        ]);

        $result = $this->restaurantService->roomCharge($id, $validated);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function markPaid(int $id): RedirectResponse
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('process-pos-orders');
        $posOrder->update(['payment_status' => 'paid']);

        return $this->redirectRoute('restaurant.pos-orders.index', 'Payment recorded successfully');
    }

    public function voucher(int $id)
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('process-pos-orders');
        $posOrder->load('outlet.property', 'posOrderItems.menuItem', 'table');

        $html = view('vouchers.pos-receipt', ['order' => $posOrder])->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="receipt-' . $posOrder->order_number . '.pdf"',
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $posOrder = $this->posOrderRepo->findOrFail($id);
        $this->authorize('process-pos-orders');
        $this->posOrderRepo->delete($id);

        return $this->redirectRoute('restaurant.pos-orders.index', 'Order deleted successfully');
    }
}
