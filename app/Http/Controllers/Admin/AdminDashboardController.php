<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService) {}

    public function index(): Response
    {
        $this->authorize('viewAdminDashboard');

        return $this->renderInertia('SuperAdmin/Dashboard', [
            'metrics' => $this->dashboardService->getSuperAdminMetrics(),
        ]);
    }
}
