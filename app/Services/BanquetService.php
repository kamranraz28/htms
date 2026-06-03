<?php

namespace App\Services;

use App\Repositories\EventBookingRepository;
use App\Repositories\BanquetHallRepository;

class BanquetService extends BaseService
{
    public function __construct(
        protected EventBookingRepository $bookingRepo,
        protected BanquetHallRepository $hallRepo,
    ) {}

    public function createBooking(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $booking = $this->bookingRepo->create([
                'banquet_hall_id'   => $data['banquet_hall_id'],
                'guest_id'          => $data['guest_id'],
                'event_type'        => $data['event_type'],
                'event_date'        => $data['event_date'],
                'start_time'        => $data['start_time'],
                'end_time'          => $data['end_time'],
                'expected_guests'   => $data['expected_guests'],
                'status'            => 'confirmed',
                'total_amount'      => $data['total_amount'] ?? 0,
                'advance_amount'    => $data['advance_amount'] ?? 0,
                'special_requests'  => $data['special_requests'] ?? null,
                'arrangements'      => $data['arrangements'] ?? null,
                'created_by'        => auth()->id(),
            ]);

            return $this->success($booking->load('banquetHall', 'guest'), 'Event booking created');
        });
    }

    public function checkHallAvailability($hallId, $date, $startTime, $endTime): array
    {
        return $this->tryCatch(function () use ($hallId, $date, $startTime, $endTime) {
            $available = $this->hallRepo->getAvailableHalls($date, $startTime, $endTime)
                ->where('id', $hallId)
                ->isNotEmpty();

            return $this->success(['available' => $available]);
        });
    }

    public function calculateEventCost(array $data): array
    {
        try {
            $hall           = $this->hallRepo->findOrFail($data['banquet_hall_id']);
            $basePrice      = $hall->base_price;
            $guestCount     = $data['expected_guests'] ?? 0;
            $perPlate       = $data['per_plate_cost'] ?? 0;
            $decorationCost = $data['decoration_cost'] ?? 0;
            $extras         = $data['extras'] ?? [];

            $foodCost       = $guestCount * $perPlate;
            $extraCharges   = collect($extras)->sum('amount');
            $subtotal       = $basePrice + $foodCost + $decorationCost + $extraCharges;
            $tax            = $subtotal * 0.10;
            $grandTotal     = $subtotal + $tax;

            return $this->success([
                'hall_price'       => $basePrice,
                'food_cost'        => $foodCost,
                'decoration_cost'  => $decorationCost,
                'extra_charges'    => $extraCharges,
                'subtotal'         => $subtotal,
                'tax'              => $tax,
                'grand_total'      => $grandTotal,
            ]);
        } catch (\Throwable $e) {
            return $this->error('Cost calculation failed: ' . $e->getMessage());
        }
    }

    public function manageResourceAllocation($bookingId, array $resources): array
    {
        return $this->tryCatch(function () use ($bookingId, $resources) {
            $booking = $this->bookingRepo->findOrFail($bookingId);

            foreach ($resources as $resource) {
                $booking->resources()->create([
                    'resource_type' => $resource['type'],
                    'description'   => $resource['description'] ?? null,
                    'quantity'      => $resource['quantity'] ?? 1,
                    'cost'          => $resource['cost'] ?? 0,
                ]);
            }

            return $this->success($booking->load('resources'), 'Resources allocated');
        });
    }
}
