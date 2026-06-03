<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Inertia\Response;

class OccupancyReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewOccupancyReports');

        $data = $this->reportService->getOccupancyReport($request->only(['property_id', 'start_date', 'end_date', 'group_by']));

        return $this->renderInertia('Reports/Occupancy', [
            'data' => $data['data'] ?? [],
            'filters' => $request->only(['property_id', 'start_date', 'end_date', 'group_by']),
        ]);
    }
}
