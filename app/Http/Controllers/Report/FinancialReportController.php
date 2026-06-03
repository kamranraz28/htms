<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Inertia\Response;

class FinancialReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewFinancialReports');

        $data = $this->reportService->getFinancialReport($request->only(['property_id', 'start_date', 'end_date', 'report_type']));

        return $this->renderInertia('Reports/Financial', [
            'data' => $data['data'] ?? [],
            'filters' => $request->only(['property_id', 'start_date', 'end_date', 'report_type']),
        ]);
    }
}
