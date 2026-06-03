<?php

namespace App\Services;

use App\Repositories\ReservationRepository;
use App\Repositories\InvoiceRepository;
use App\Repositories\RoomRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportService extends BaseService
{
    public function __construct(
        protected ReservationRepository $reservationRepo,
        protected InvoiceRepository $invoiceRepo,
        protected RoomRepository $roomRepo,
    ) {}

    public function generateOccupancyReport($propertyId, $dateRange): array
    {
        return $this->tryCatch(function () use ($propertyId, $dateRange) {
            $reservations = $this->reservationRepo->getReservationsByDateRange($dateRange['start'], $dateRange['end']);
            $totalRooms   = $this->roomRepo->findByField('property_id', $propertyId)->count();

            $monthly = $reservations->groupBy(fn($r) => $r->created_at->format('Y-m'))->map(function ($group) use ($totalRooms) {
                $occupied = $group->where('status', 'checked_in')->count();
                return [
                    'month'          => $group->first()->created_at->format('F Y'),
                    'reservations'   => $group->count(),
                    'occupied'       => $occupied,
                    'occupancy_rate' => $totalRooms > 0 ? round(($occupied / $totalRooms) * 100, 2) : 0,
                ];
            });

            return $this->success([
                'period'     => $dateRange,
                'monthly'    => $monthly,
                'avg_rate'   => $monthly->avg('occupancy_rate'),
            ]);
        });
    }

    public function generateRevenueReport($propertyId, $dateRange): array
    {
        return $this->tryCatch(function () use ($propertyId, $dateRange) {
            $invoices = $this->invoiceRepo->findByField('property_id', $propertyId)
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);

            $daily = $invoices->groupBy(fn($i) => $i->created_at->toDateString())->map(function ($group) {
                return [
                    'date'  => $group->first()->created_at->toDateString(),
                    'count' => $group->count(),
                    'total' => $group->sum('total_amount'),
                ];
            });

            return $this->success([
                'period'      => $dateRange,
                'daily'       => $daily,
                'total_count' => $invoices->count(),
                'total_revenue' => $invoices->sum('total_amount'),
            ]);
        });
    }

    public function generateFinancialReport($propertyId, $dateRange): array
    {
        return $this->tryCatch(function () use ($propertyId, $dateRange) {
            $invoices = $this->invoiceRepo->findByField('property_id', $propertyId)
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);

            return $this->success([
                'period'          => $dateRange,
                'total_revenue'   => $invoices->sum('total_amount'),
                'total_collected' => $invoices->where('status', 'paid')->sum('total_amount'),
                'total_pending'   => $invoices->whereIn('status', ['pending', 'overdue'])->sum('total_amount'),
                'by_payment_method' => $invoices->groupBy('payment_method')->map->sum('total_amount'),
            ]);
        });
    }

    public function exportToPdf($view, $data, $filename): array
    {
        try {
            $pdf = Pdf::loadView($view, $data);
            $output = $pdf->download($filename . '.pdf');
            return $this->success(['file' => $output->getFileContent(), 'filename' => $filename . '.pdf']);
        } catch (\Throwable $e) {
            return $this->error('PDF export failed: ' . $e->getMessage());
        }
    }

    public function exportToExcel($data, $filename): array
    {
        try {
            $export = new \App\Exports\ArrayExport($data);
            $output = Excel::raw($export, \Maatwebsite\Excel\Excel::XLSX);
            return $this->success(['file' => $output, 'filename' => $filename . '.xlsx']);
        } catch (\Throwable $e) {
            return $this->error('Excel export failed: ' . $e->getMessage());
        }
    }

    public function generateExecutiveDashboard($propertyId): array
    {
        return $this->tryCatch(function () use ($propertyId) {
            $today     = now()->toDateString();
            $monthStart = now()->startOfMonth()->toDateString();

            $occupancy = $this->generateOccupancyReport($propertyId, ['start' => $monthStart, 'end' => $today]);
            $revenue   = $this->generateRevenueReport($propertyId, ['start' => $monthStart, 'end' => $today]);

            return $this->success([
                'occupancy' => $occupancy['data'] ?? [],
                'revenue'   => $revenue['data'] ?? [],
            ]);
        });
    }
}
