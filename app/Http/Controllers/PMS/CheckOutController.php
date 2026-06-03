<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCheckOutRequest;
use App\Models\CheckOut;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class CheckOutController extends Controller
{
    public function __construct(protected ReservationService $reservationService) {}

    public function create(Request $request): Response
    {
        $this->authorize('create', CheckOut::class);

        $reservation = null;
        if ($request->get('reservation')) {
            $reservation = Reservation::with('guest', 'reservationRooms.room', 'checkIns', 'invoices', 'posOrders')
                ->findOrFail($request->get('reservation'));
        }

        return $this->renderInertia('PMS/CheckOuts/Create', [
            'reservation' => $reservation,
            'checkedIn' => Reservation::where('booking_status', 'checked_in')
                ->with('guest', 'reservationRooms.room')
                ->get(),
        ]);
    }

    public function store(StoreCheckOutRequest $request): RedirectResponse
    {
        $result = $this->reservationService->processCheckOut($request->validated());

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('pms.reservations.index', 'Check-out completed successfully');
    }

    public function show(int $id): Response
    {
        $checkOut = CheckOut::with('reservation.guest', 'room', 'guest')->findOrFail($id);
        $this->authorize('view', $checkOut);

        return $this->renderInertia('PMS/CheckOuts/Show', ['checkOut' => $checkOut]);
    }

    public function splitBilling(Request $request, int $reservationId): RedirectResponse
    {
        $this->authorize('update', Reservation::class);
        $validated = $request->validate([
            'splits' => 'required|array|min:2',
            'splits.*.guest_id' => 'required|exists:guests,id',
            'splits.*.amount' => 'required|numeric|min:0',
            'splits.*.items' => 'nullable|array',
        ]);

        $result = $this->reservationService->splitBilling($reservationId, $validated['splits']);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function advanceAdjustment(Request $request, int $reservationId): RedirectResponse
    {
        $this->authorize('update', Reservation::class);
        $validated = $request->validate([
            'amount' => 'required|numeric',
            'type' => 'required|in:add,discount,refund',
            'reason' => 'required|string',
        ]);

        $result = $this->reservationService->adjustAdvance($reservationId, $validated);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }
}
