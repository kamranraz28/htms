<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCheckInRequest;
use App\Models\CheckIn;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class CheckInController extends Controller
{
    public function __construct(protected ReservationService $reservationService) {}

    public function create(Request $request): Response
    {
        $this->authorize('create', CheckIn::class);

        $reservationId = $request->get('reservation');
        $reservation = $reservationId ? Reservation::with('guest', 'reservationRooms.room', 'ratePlan')->findOrFail($reservationId) : null;

        return $this->renderInertia('PMS/CheckIns/Create', [
            'reservation' => $reservation,
            'availableRooms' => Room::where('status', 'available')->get(),
        ]);
    }

    public function store(StoreCheckInRequest $request): RedirectResponse
    {
        $result = $this->reservationService->processCheckIn($request->validated());

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('pms.reservations.show', 'Check-in completed successfully', ['reservation' => $result['data']['reservation_id']]);
    }

    public function show(int $id): Response
    {
        $checkIn = CheckIn::with('reservation.guest', 'room', 'guest')->findOrFail($id);
        $this->authorize('view', $checkIn);

        return $this->renderInertia('PMS/CheckIns/Show', ['checkIn' => $checkIn]);
    }

    public function groupCheckIn(Request $request): Response
    {
        $this->authorize('create', CheckIn::class);

        return $this->renderInertia('PMS/CheckIns/Group', [
            'reservations' => Reservation::where('booking_status', 'confirmed')
                ->whereDate('check_in_date', today())
                ->with('guest', 'reservationRooms.room')
                ->get(),
        ]);
    }

    public function processGroupCheckIn(Request $request): RedirectResponse
    {
        $this->authorize('create', CheckIn::class);
        $validated = $request->validate([
            'reservation_ids' => 'required|array',
            'reservation_ids.*' => 'exists:reservations,id',
        ]);

        $results = [];
        foreach ($validated['reservation_ids'] as $reservationId) {
            $results[] = $this->reservationService->processCheckIn(['reservation_id' => $reservationId]);
        }

        return $this->redirectRoute('pms.reservations.index', 'Group check-in completed');
    }
}
