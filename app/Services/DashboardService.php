<?php

namespace App\Services;

use App\Repositories\ReservationRepository;
use App\Repositories\InvoiceRepository;
use App\Repositories\RoomRepository;
use App\Repositories\GuestRepository;

class DashboardService extends BaseService
{
    public function __construct(
        protected ReservationRepository $reservationRepo,
        protected InvoiceRepository $invoiceRepo,
        protected RoomRepository $roomRepo,
        protected GuestRepository $guestRepo,
    ) {}

    public function getExecutiveMetrics($propertyId): array
    {
        return $this->tryCatch(function () use ($propertyId) {
            $rooms    = $this->roomRepo->findByField('property_id', $propertyId);
            $checkedIn = $this->reservationRepo->getCheckedInRooms($propertyId)->count();

            return $this->success([
                'total_rooms'      => $rooms->count(),
                'occupied'         => $checkedIn,
                'occupancy_rate'   => $rooms->count() > 0 ? round(($checkedIn / $rooms->count()) * 100, 2) : 0,
                'total_guests'     => $this->guestRepo->all()->count(),
                'today_arrivals'   => $this->reservationRepo->getArrivalsToday($propertyId)->count(),
                'today_departures' => $this->reservationRepo->getDeparturesToday($propertyId)->count(),
            ]);
        });
    }

    public function getRevenueAnalytics($propertyId, $period): array
    {
        return $this->tryCatch(function () use ($propertyId, $period) {
            $startDate = match ($period) {
                'week'  => now()->startOfWeek(),
                'month' => now()->startOfMonth(),
                'year'  => now()->startOfYear(),
                default => now()->startOfMonth(),
            };

            $invoices = $this->invoiceRepo->findByField('property_id', $propertyId)
                ->where('created_at', '>=', $startDate);

            return $this->success([
                'period'        => $period,
                'total_revenue' => $invoices->sum('total_amount'),
                'total_count'   => $invoices->count(),
                'average'       => $invoices->count() > 0 ? $invoices->avg('total_amount') : 0,
            ]);
        });
    }

    public function getOccupancyAnalytics($propertyId, $period): array
    {
        return $this->tryCatch(function () use ($propertyId, $period) {
            $days = match ($period) {
                'week'  => 7,
                'month' => 30,
                'year'  => 365,
                default => 30,
            };

            $startDate = now()->subDays($days);
            $reservations = $this->reservationRepo->getReservationsByDateRange($startDate, now());
            $totalRooms   = $this->roomRepo->findByField('property_id', $propertyId)->count();

            $daily = collect();
            for ($i = 0; $i < $days; $i++) {
                $date     = now()->subDays($days - $i - 1);
                $occupied = $reservations->filter(fn($r) => $r->check_in <= $date && $r->check_out >= $date)->count();
                $daily->push([
                    'date'   => $date->toDateString(),
                    'rate'   => $totalRooms > 0 ? round(($occupied / $totalRooms) * 100, 2) : 0,
                ]);
            }

            return $this->success($daily);
        });
    }

    public function getBookingTrends($propertyId, $period): array
    {
        return $this->tryCatch(function () use ($propertyId, $period) {
            $months = match ($period) {
                'quarter' => 3,
                'year'    => 12,
                default   => 6,
            };

            $startDate = now()->subMonths($months);
            $reservations = $this->reservationRepo->getReservationsByDateRange($startDate, now())
                ->where('property_id', $propertyId);

            $monthly = $reservations->groupBy(fn($r) => $r->created_at->format('Y-m'))->map(function ($group) {
                return [
                    'month' => $group->first()->created_at->format('M Y'),
                    'count' => $group->count(),
                    'revenue' => $group->sum('total_amount'),
                ];
            });

            return $this->success($monthly->values());
        });
    }

    public function getKpiCards($propertyId): array
    {
        return $this->tryCatch(function () use ($propertyId) {
            $todayRevenue = $this->invoiceRepo->findByField('property_id', $propertyId)
                ->whereDate('created_at', today())
                ->sum('total_amount');

            $rooms = $this->roomRepo->findByField('property_id', $propertyId);

            return $this->success([
                'today_revenue'     => $todayRevenue,
                'occupancy_rate'    => $rooms->count() > 0
                    ? round(($rooms->where('status', 'occupied')->count() / $rooms->count()) * 100, 2) : 0,
                'available_rooms'   => $rooms->where('status', 'available')->count(),
                'pending_checkouts' => $this->reservationRepo->getDeparturesToday($propertyId)->count(),
            ]);
        });
    }

    public function getSuperAdminMetrics(): array
    {
        return $this->tryCatch(function () {
            $totalRooms = $this->roomRepo->all()->count();
            $totalGuests = $this->guestRepo->all()->count();
            $totalReservations = $this->reservationRepo->all()->count();
            $totalRevenue = $this->invoiceRepo->all()->sum('total_amount');
            $checkedIn = $this->reservationRepo->all()->where('status', 'checked_in')->count();
            $todayRevenue = $this->invoiceRepo->all()->whereDate('created_at', today())->sum('total_amount');
            $todayArrivals = $this->reservationRepo->all()->whereDate('check_in', today())->count();
            $todayDepartures = $this->reservationRepo->all()->whereDate('check_out', today())->count();

            return $this->success([
                'total_rooms'        => $totalRooms,
                'total_guests'       => $totalGuests,
                'total_reservations' => $totalReservations,
                'total_revenue'      => $totalRevenue,
                'checked_in'         => $checkedIn,
                'occupancy_rate'     => $totalRooms > 0 ? round(($checkedIn / $totalRooms) * 100, 2) : 0,
                'today_revenue'      => $todayRevenue,
                'today_arrivals'     => $todayArrivals,
                'today_departures'   => $todayDepartures,
            ]);
        });
    }
}
