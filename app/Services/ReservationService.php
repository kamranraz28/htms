<?php

namespace App\Services;

use App\Repositories\ReservationRepository;
use App\Repositories\RoomRepository;
use App\Repositories\RoomTypeRepository;
use App\Repositories\GuestRepository;
use App\Repositories\InvoiceRepository;
use App\Models\Reservation;
use Carbon\Carbon;

class ReservationService extends BaseService
{
    public function __construct(
        protected ReservationRepository $reservationRepo,
        protected RoomRepository $roomRepo,
        protected RoomTypeRepository $roomTypeRepo,
        protected GuestRepository $guestRepo,
        protected InvoiceRepository $invoiceRepo,
    ) {}

    public function createReservation(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $reservation = $this->reservationRepo->create([
                'guest_id'       => $data['guest_id'],
                'property_id'    => $data['property_id'],
                'check_in'       => $data['check_in'],
                'check_out'      => $data['check_out'],
                'adults'         => $data['adults'] ?? 1,
                'children'       => $data['children'] ?? 0,
                'status'         => 'confirmed',
                'source'         => $data['source'] ?? 'direct',
                'special_requests' => $data['special_requests'] ?? null,
                'total_amount'   => $data['total_amount'] ?? 0,
                'paid_amount'    => $data['paid_amount'] ?? 0,
            ]);

            if (!empty($data['rooms'])) {
                foreach ($data['rooms'] as $roomData) {
                    $reservation->reservationRooms()->create([
                        'room_id'    => $roomData['room_id'],
                        'rate'       => $roomData['rate'],
                        'check_in'   => $data['check_in'],
                        'check_out'  => $data['check_out'],
                        'status'     => 'confirmed',
                    ]);
                }
            }

            return $this->success($reservation->load('guest', 'reservationRooms.room'), 'Reservation created successfully');
        });
    }

    public function checkAvailability($roomTypeId, $checkIn, $checkOut): array
    {
        return $this->tryCatch(function () use ($roomTypeId, $checkIn, $checkOut) {
            $available = $this->roomRepo->findAvailable($checkIn, $checkOut, $roomTypeId);
            return $this->success([
                'available_rooms' => $available,
                'total'           => $available->count(),
            ]);
        });
    }

    public function modifyReservation($id, array $data): array
    {
        return $this->tryCatch(function () use ($id, $data) {
            $reservation = $this->reservationRepo->update($id, $data);
            return $this->success($reservation->fresh()->load('guest', 'reservationRooms.room'), 'Reservation modified successfully');
        });
    }

    public function cancelReservation($id, $reason): array
    {
        return $this->tryCatch(function () use ($id, $reason) {
            $reservation = $this->reservationRepo->update($id, [
                'status'          => 'cancelled',
                'cancelled_at'    => now(),
                'cancellation_reason' => $reason,
            ]);

            foreach ($reservation->reservationRooms as $rr) {
                $rr->update(['status' => 'cancelled']);
                $this->roomRepo->updateStatus($rr->room_id, 'available');
            }

            return $this->success($reservation, 'Reservation cancelled successfully');
        });
    }

    public function processCheckIn($reservationRoomId): array
    {
        return $this->tryCatch(function () use ($reservationRoomId) {
            $rr = \App\Models\ReservationRoom::findOrFail($reservationRoomId);
            $rr->update(['status' => 'checked_in', 'checked_in_at' => now()]);
            $this->roomRepo->updateStatus($rr->room_id, 'occupied');

            $reservation = $rr->reservation;
            if ($reservation->reservationRooms()->where('status', '!=', 'checked_in')->count() === 0) {
                $reservation->update(['status' => 'checked_in', 'checked_in_at' => now()]);
            }

            return $this->success($rr->load('reservation.guest', 'room'), 'Check-in successful');
        });
    }

    public function processCheckOut($reservationRoomId): array
    {
        return $this->tryCatch(function () use ($reservationRoomId) {
            $rr = \App\Models\ReservationRoom::findOrFail($reservationRoomId);
            $rr->update(['status' => 'checked_out', 'checked_out_at' => now()]);
            $this->roomRepo->updateStatus($rr->room_id, 'cleaning');

            $reservation = $rr->reservation;
            if ($reservation->reservationRooms()->whereIn('status', ['checked_in', 'confirmed'])->count() === 0) {
                $reservation->update(['status' => 'checked_out', 'checked_out_at' => now()]);
            }

            return $this->success($rr->load('reservation.guest', 'room'), 'Check-out successful');
        });
    }

    public function walkInReservation(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $guest = $this->guestRepo->create([
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'email'      => $data['email'] ?? null,
                'phone'      => $data['phone'],
            ]);

            $data['guest_id'] = $guest->id;
            return $this->createReservation($data);
        });
    }

    public function calculatePrice($roomTypeId, $checkIn, $checkOut, $ratePlanId = null): array
    {
        return $this->tryCatch(function () use ($roomTypeId, $checkIn, $checkOut, $ratePlanId) {
            $roomType   = $this->roomTypeRepo->findOrFail($roomTypeId);
            $checkIn    = Carbon::parse($checkIn);
            $checkOut   = Carbon::parse($checkOut);
            $nights     = $checkIn->diffInDays($checkOut);

            $rate = $roomType->base_price;
            if ($ratePlanId) {
                $ratePlan = $roomType->ratePlans()->find($ratePlanId);
                $rate = $ratePlan?->price ?? $rate;
            }

            $total = $rate * $nights;
            return $this->success([
                'room_type'  => $roomType->name,
                'rate'       => $rate,
                'nights'     => $nights,
                'subtotal'   => $total,
                'tax'        => $total * 0.10,
                'grand_total' => $total * 1.10,
            ]);
        });
    }
}
