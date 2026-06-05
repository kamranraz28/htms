<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Support\Facades\DB;
use Inertia\Response;

class HRDashboardController extends Controller
{
    public function index(): Response
    {
        $this->authorize('manage-employees');

        $totalEmployees = Employee::count();
        $today = now()->toDateString();

        $presentToday = Attendance::whereDate('date', $today)
            ->where('status', 'present')
            ->count();

        $onLeave = LeaveRequest::whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->where('status', 'approved')
            ->count();

        $pendingLeaves = LeaveRequest::where('status', 'pending')->count();

        $newHires = Employee::whereMonth('joining_date', now()->month)
            ->whereYear('joining_date', now()->year)
            ->count();

        $departments = Department::withCount('employees')
            ->get()
            ->map(fn($d) => [
                'label' => $d->name,
                'value' => $d->employees_count,
            ]);

        $genderRatio = Employee::select('gender', DB::raw('count(*) as count'))
            ->groupBy('gender')
            ->get()
            ->map(fn($g) => [
                'label' => ucfirst($g->gender ?? 'Other'),
                'value' => $g->count,
            ]);

        return $this->renderInertia('HR/Dashboard', [
            'metrics' => [
                ['title' => 'Total Employees', 'value' => (string) $totalEmployees, 'subtitle' => 'Active staff', 'icon' => 'guests', 'trend' => $totalEmployees, 'trendValue' => $newHires, 'color' => 'amber'],
                ['title' => 'Present Today', 'value' => (string) $presentToday, 'subtitle' => now()->format('M d, Y'), 'icon' => 'checkins', 'trend' => $totalEmployees ? round($presentToday / $totalEmployees * 100) : 0, 'trendValue' => 0, 'color' => 'emerald'],
                ['title' => 'On Leave', 'value' => (string) $onLeave, 'subtitle' => 'Today', 'icon' => 'bookings', 'trend' => $onLeave, 'trendValue' => -$onLeave, 'color' => 'blue'],
                ['title' => 'Pending Leaves', 'value' => (string) $pendingLeaves, 'subtitle' => 'Awaiting approval', 'icon' => 'occupancy', 'trend' => $pendingLeaves, 'trendValue' => 0, 'color' => 'purple'],
            ],
            'departments' => $departments,
            'genderRatio' => $genderRatio,
        ]);
    }
}
