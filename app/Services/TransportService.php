<?php

namespace App\Services;

use App\Repositories\TransportBookingRepository;
use App\Repositories\VehicleRepository;

class TransportService extends BaseService
{
    public function __construct(
        protected TransportBookingRepository $bookingRepo,
        protected VehicleRepository $vehicleRepo,
    ) {}

    public function bookTransport(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $booking = $this->bookingRepo->create([
                'guest_id'       => $data['guest_id'],
                'vehicle_id'     => $data['vehicle_id'] ?? null,
                'pickup_location' => $data['pickup_location'],
                'drop_location'  => $data['drop_location'],
                'pickup_datetime' => $data['pickup_datetime'],
                'trip_type'      => $data['trip_type'] ?? 'one_way',
                'passengers'     => $data['passengers'] ?? 1,
                'status'         => 'pending',
                'amount'         => $data['amount'] ?? 0,
                'notes'          => $data['notes'] ?? null,
            ]);

            return $this->success($booking->load('guest', 'vehicle'), 'Transport booked');
        });
    }

    public function assignDriver($bookingId, $driverId): array
    {
        return $this->tryCatch(function () use ($bookingId, $driverId) {
            $booking = $this->bookingRepo->update($bookingId, [
                'driver_id' => $driverId,
                'status'    => 'assigned',
            ]);

            return $this->success($booking->load('driver'), 'Driver assigned');
        });
    }

    public function trackTrip($bookingId): array
    {
        return $this->tryCatch(function () use ($bookingId) {
            $booking  = $this->bookingRepo->findOrFail($bookingId);
            $location = \App\Models\TripLocation::where('transport_booking_id', $bookingId)
                ->latest()
                ->first();

            return $this->success([
                'booking'  => $booking->load('vehicle', 'driver'),
                'last_location' => $location,
                'status'   => $booking->status,
            ]);
        });
    }
}
