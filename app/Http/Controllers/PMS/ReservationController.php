<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Models\Reservation;
use App\Repositories\ReservationRepository;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class ReservationController extends Controller
{
    public function __construct(
        protected ReservationRepository $reservationRepo,
        protected ReservationService $reservationService,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Reservation::class);

        return $this->renderInertia('PMS/Reservations/Index', [
            'reservations' => $this->reservationRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Reservation::class);

        return $this->renderInertia('PMS/Reservations/Create');
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $result = $this->reservationService->createReservation($request->validated());

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('pms.reservations.show', 'Reservation created successfully', ['reservation' => $result['data']['id']]);
    }

    public function show(int $id): Response
    {
        $reservation = $this->reservationRepo->findOrFail($id);
        $this->authorize('view', $reservation);

        return $this->renderInertia('PMS/Reservations/Show', [
            'reservation' => $reservation->load(
                'property', 'branch', 'guest', 'ratePlan', 'promoCode', 'coupon',
                'reservationRooms.room', 'checkIns', 'checkOuts', 'invoices'
            ),
        ]);
    }

    public function edit(int $id): Response
    {
        $reservation = $this->reservationRepo->findOrFail($id);
        $this->authorize('update', $reservation);

        return $this->renderInertia('PMS/Reservations/Edit', [
            'reservation' => $reservation->load('reservationRooms'),
        ]);
    }

    public function update(UpdateReservationRequest $request, int $id): RedirectResponse
    {
        $result = $this->reservationService->updateReservation($id, $request->validated());

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('pms.reservations.show', 'Reservation updated successfully', ['reservation' => $id]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $reservation = $this->reservationRepo->findOrFail($id);
        $this->authorize('delete', $reservation);
        $this->reservationRepo->delete($id);

        return $this->redirectRoute('pms.reservations.index', 'Reservation deleted successfully');
    }

    public function cancel(int $id, Request $request): RedirectResponse
    {
        $reservation = $this->reservationRepo->findOrFail($id);
        $this->authorize('update', $reservation);

        $result = $this->reservationService->cancelReservation($id, $request->input('reason'));

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectBack('Reservation cancelled successfully');
    }

    public function checkAvailability(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'room_type_id' => 'nullable|exists:room_types,id',
            'property_id' => 'required|exists:properties,id',
        ]);

        $available = $this->reservationService->checkAvailability($validated);

        return response()->json($available);
    }

    public function walkIn(): Response
    {
        $this->authorize('create', Reservation::class);

        return $this->renderInertia('PMS/Reservations/WalkIn');
    }

    public function storeWalkIn(StoreReservationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['source'] = 'walk_in';
        $data['booking_channel'] = 'front_desk';

        $result = $this->reservationService->createReservation($data);

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('pms.check-in.create', 'Walk-in reservation created. Proceed to check-in.', ['reservation' => $result['data']['id']]);
    }
}
