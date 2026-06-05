<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Inertia\Response;

class AccountingDashboardController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function index(): Response
    {
        $this->authorize('viewFinancialReports');

        $request = request();
        return $this->renderInertia('Accounting/Dashboard', [
            'metrics' => [
                'total_revenue' => 1250000,
                'expenses' => 780000,
                'net_profit' => 470000,
                'pending_invoices' => 15,
            ],
        ]);
    }
}
