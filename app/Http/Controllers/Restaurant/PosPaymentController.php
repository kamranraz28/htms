<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\PosOrder;
use App\Models\PosPayment;
use App\Services\RestaurantService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class PosPaymentController extends Controller
{
    public function __construct(protected RestaurantService $restaurantService) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', PosPayment::class);

        $query = PosPayment::with('posOrder.outlet', 'paymentMethod');
        if ($request->filled('outlet_id')) {
            $query->whereHas('posOrder', fn($q) => $q->where('outlet_id', $request->outlet_id));
        }

        return $this->renderInertia('Restaurant/Payments/Index', [
            'payments' => $query->orderBy('created_at', 'desc')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function process(Request $request, int $orderId): RedirectResponse
    {
        $this->authorize('create', PosPayment::class);
        $validated = $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:0',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $result = $this->restaurantService->processPayment($orderId, $validated);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function void(int $id): RedirectResponse
    {
        $payment = PosPayment::findOrFail($id);
        $this->authorize('update', $payment);
        $payment->update(['status' => 'voided']);

        return $this->redirectBack('Payment voided');
    }
}
