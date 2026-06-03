<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Inertia\Response;

class ExecutiveReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewExecutiveReports');

        $data = $this->reportService->getExecutiveDashboard($request->only(['property_id', 'start_date', 'end_date']));

        return $this->renderInertia('Reports/Executive', [
            'data' => $data['data'] ?? [],
            'filters' => $request->only(['property_id', 'start_date', 'end_date']),
        ]);
    }
}
