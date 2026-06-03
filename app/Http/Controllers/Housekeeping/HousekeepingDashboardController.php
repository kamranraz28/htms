<?php

namespace App\Http\Controllers\Housekeeping;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingTask;
use App\Models\Room;
use Inertia\Response;

class HousekeepingDashboardController extends Controller
{
    public function index(): Response
    {
        $this->authorize('manage-housekeeping');

        $stats = [
            'total_rooms' => Room::count(),
            'clean_rooms' => Room::where('status', 'available')->count(),
            'dirty_rooms' => Room::where('status', 'housekeeping')->count(),
            'maintenance_rooms' => Room::where('status', 'maintenance')->count(),
            'pending_tasks' => HousekeepingTask::whereIn('status', ['pending', 'assigned'])->count(),
            'in_progress_tasks' => HousekeepingTask::where('status', 'in_progress')->count(),
            'completed_today' => HousekeepingTask::where('status', 'completed')
                ->whereDate('completed_at', today())->count(),
            'overdue_tasks' => HousekeepingTask::whereIn('status', ['pending', 'assigned', 'in_progress'])
                ->where('scheduled_time', '<', now())->count(),
        ];

        $tasks = HousekeepingTask::with(['room', 'assignedTo', 'createdBy'])
            ->whereIn('status', ['pending', 'assigned', 'in_progress'])
            ->orderBy('priority', 'desc')
            ->orderBy('scheduled_time')
            ->limit(20)
            ->get();

        return $this->renderInertia('Housekeeping/Dashboard', [
            'stats' => $stats,
            'pendingTasks' => $tasks,
        ]);
    }
}
