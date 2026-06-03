<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Inertia\Response;

class HousekeepingReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewHousekeepingReports');

        $data = $this->reportService->getHousekeepingReport($request->only(['property_id', 'start_date', 'end_date', 'status']));

        return $this->renderInertia('Reports/Housekeeping', [
            'data' => $data['data'] ?? [],
            'filters' => $request->only(['property_id', 'start_date', 'end_date', 'status']),
        ]);
    }
}
