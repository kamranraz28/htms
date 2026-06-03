<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(protected ReservationService $reservationService) {}

    public function index(): JsonResponse
    {
        $reservations = Reservation::with('guest', 'reservationRooms.room', 'ratePlan')
            ->orderBy('created_at', 'desc')
            ->paginate(request('per_page', 15));

        return $this->jsonSuccess(ReservationResource::collection($reservations));
    }

    public function show(int $id): JsonResponse
    {
        $reservation = Reservation::with('guest', 'reservationRooms.room', 'ratePlan', 'invoices')->findOrFail($id);

        return $this->jsonSuccess(new ReservationResource($reservation));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'guest_id' => 'required|exists:guests,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'no_of_adults' => 'required|integer|min:1',
            'no_of_children' => 'nullable|integer|min:0',
            'no_of_rooms' => 'required|integer|min:1',
            'room_type_id' => 'required|exists:room_types,id',
            'rate_plan_id' => 'nullable|exists:rate_plans,id',
            'promo_code' => 'nullable|string|max:50',
            'special_requests' => 'nullable|string',
            'source' => 'nullable|string|max:100',
        ]);

        $result = $this->reservationService->createReservation($validated);

        if (!$result['success']) {
            return $this->jsonError($result['message'], null, 422);
        }

        return $this->jsonSuccess(new ReservationResource($result['data']), 'Reservation created', 201);
    }

    public function cancel(int $id, Request $request): JsonResponse
    {
        $request->validate(['reason' => 'nullable|string']);

        $result = $this->reservationService->cancelReservation($id, $request->reason);

        if (!$result['success']) {
            return $this->jsonError($result['message'], null, 422);
        }

        return $this->jsonSuccess(null, 'Reservation cancelled');
    }

    public function checkAvailability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'room_type_id' => 'nullable|exists:room_types,id',
        ]);

        $result = $this->reservationService->checkAvailability($validated);

        return $this->jsonSuccess($result);
    }
}
