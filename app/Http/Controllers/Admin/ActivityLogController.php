<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Response;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewActivityLogs');

        $logs = ActivityLog::with('causer')
            ->orderBy('created_at', 'desc')
            ->paginate($this->getPerPage());

        return $this->renderInertia('Admin/ActivityLogs/Index', [
            'logs' => $logs,
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function show(int $id): Response
    {
        $this->authorize('viewActivityLogs');
        $log = ActivityLog::with('causer')->findOrFail($id);

        return $this->renderInertia('Admin/ActivityLogs/Show', [
            'log' => $log,
        ]);
    }
}
