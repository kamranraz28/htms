<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\KOT;
use App\Models\PosOrder;
use App\Models\Table;
use App\Models\Outlet;
use App\Models\PosOrderItem;
use Inertia\Response;
use Illuminate\Support\Facades\DB;

class RestaurantDashboardController extends Controller
{
    public function index(): Response
    {
        $this->authorize('manage-outlets');

        $today = today();
        $userRole = auth()->user()?->roles->first()?->name;
        $propertyId = $userRole === 'super-admin' ? null : session('current_property_id');

        $ordersToday = PosOrder::whereDate('created_at', $today)
            ->when($propertyId, fn($q) => $q->whereHas('outlet', fn($q) => $q->where('property_id', $propertyId)))
            ->count();

        $revenueToday = PosOrder::whereDate('created_at', $today)
            ->where('payment_status', 'paid')
            ->when($propertyId, fn($q) => $q->whereHas('outlet', fn($q) => $q->where('property_id', $propertyId)))
            ->sum('grand_total');

        $totalTables = Table::when($propertyId, fn($q) => $q->whereHas('outlet', fn($q) => $q->where('property_id', $propertyId)))->count();
        $activeTables = Table::where('status', 'occupied')
            ->when($propertyId, fn($q) => $q->whereHas('outlet', fn($q) => $q->where('property_id', $propertyId)))
            ->count();

        $avgOrderValue = $ordersToday > 0
            ? PosOrder::whereDate('created_at', $today)
                ->when($propertyId, fn($q) => $q->whereHas('outlet', fn($q) => $q->where('property_id', $propertyId)))
                ->avg('grand_total')
            : 0;

        $popularItems = PosOrderItem::select('menu_item_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereDate('created_at', $today)
            ->when($propertyId, fn($q) => $q->whereHas('posOrder.outlet', fn($q) => $q->where('property_id', $propertyId)))
            ->groupBy('menu_item_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->with('menuItem')
            ->get()
            ->map(fn($item) => [
                'label' => $item->menuItem?->name ?? 'Unknown',
                'value' => (int) $item->total_qty,
                'color' => match ($item->menuItem?->menu_category_id % 5) {
                    0 => '#d4a853', 1 => '#22c55e', 2 => '#3b82f6', 3 => '#f97316', default => '#ef4444',
                },
            ]);

        $hourlyRevenue = PosOrder::whereDate('created_at', $today)
            ->where('payment_status', 'paid')
            ->when($propertyId, fn($q) => $q->whereHas('outlet', fn($q) => $q->where('property_id', $propertyId)))
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('SUM(grand_total) as revenue'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->map(fn($row) => [
                'label' => $row->hour . ':00',
                'revenue' => (float) $row->revenue,
            ]);

        $stats = [
            'total_orders_today' => $ordersToday,
            'revenue_today' => $revenueToday,
            'active_tables' => $activeTables . '/' . $totalTables,
            'occupancy_pct' => $totalTables > 0 ? round(($activeTables / $totalTables) * 100) : 0,
            'avg_order_value' => round($avgOrderValue, 2),
            'pending_kots' => KOT::whereIn('status', ['pending', 'preparing'])
                ->when($propertyId, fn($q) => $q->whereHas('outlet', fn($q) => $q->where('property_id', $propertyId)))
                ->count(),
        ];

        return $this->renderInertia('Restaurant/Dashboard', [
            'stats' => $stats,
            'popularItems' => $popularItems,
            'hourlyRevenue' => $hourlyRevenue,
        ]);
    }
}
