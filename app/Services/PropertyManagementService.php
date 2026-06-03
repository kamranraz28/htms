<?php

namespace App\Services;

use App\Repositories\PropertyRepository;
use App\Repositories\RoomRepository;
use App\Repositories\ReservationRepository;
use App\Repositories\InvoiceRepository;

class PropertyManagementService extends BaseService
{
    public function __construct(
        protected PropertyRepository $propertyRepo,
        protected RoomRepository $roomRepo,
        protected ReservationRepository $reservationRepo,
        protected InvoiceRepository $invoiceRepo,
    ) {}

    public function getDashboardMetrics($propertyId): array
    {
        return $this->tryCatch(function () use ($propertyId) {
            $totalRooms   = $this->roomRepo->findByField('property_id', $propertyId)->count();
            $checkedIn    = $this->reservationRepo->getCheckedInRooms($propertyId)->count();
            $arrivals     = $this->reservationRepo->getArrivalsToday($propertyId)->count();
            $departures   = $this->reservationRepo->getDeparturesToday($propertyId)->count();
            $occupancy    = $totalRooms > 0 ? round(($checkedIn / $totalRooms) * 100, 2) : 0;

            return $this->success([
                'total_rooms'    => $totalRooms,
                'checked_in'     => $checkedIn,
                'available'      => $totalRooms - $checkedIn,
                'occupancy_rate' => $occupancy,
                'arrivals_today' => $arrivals,
                'departures_today' => $departures,
            ]);
        });
    }

    public function getOccupancyData($propertyId, $dateRange): array
    {
        return $this->tryCatch(function () use ($propertyId, $dateRange) {
            $reservations = $this->reservationRepo->getReservationsByDateRange($dateRange['start'], $dateRange['end']);
            $totalRooms   = $this->roomRepo->findByField('property_id', $propertyId)->count();

            $daily = collect();
            $period = \Carbon\CarbonPeriod::create($dateRange['start'], $dateRange['end']);
            foreach ($period as $date) {
                $occupied = $reservations->filter(fn($r) => $r->check_in <= $date && $r->check_out >= $date)->count();
                $daily->push([
                    'date'     => $date->toDateString(),
                    'occupied' => $occupied,
                    'total'    => $totalRooms,
                    'rate'     => $totalRooms > 0 ? round(($occupied / $totalRooms) * 100, 2) : 0,
                ]);
            }

            return $this->success($daily);
        });
    }

    public function getRevenueData($propertyId, $dateRange): array
    {
        return $this->tryCatch(function () use ($propertyId, $dateRange) {
            $invoices = $this->invoiceRepo->findByField('property_id', $propertyId)
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);

            $total    = $invoices->sum('total_amount');
            $paid     = $invoices->where('status', 'paid')->sum('total_amount');
            $pending  = $invoices->whereIn('status', ['pending', 'overdue'])->sum('total_amount');

            return $this->success([
                'total_revenue'  => $total,
                'collected'      => $paid,
                'outstanding'    => $pending,
                'invoice_count'  => $invoices->count(),
            ]);
        });
    }

    public function getRoomStatusSummary($propertyId): array
    {
        return $this->tryCatch(function () use ($propertyId) {
            $rooms = $this->roomRepo->findByField('property_id', $propertyId);
            return $this->success(
                $rooms->groupBy('status')->map->count()
            );
        });
    }
}
