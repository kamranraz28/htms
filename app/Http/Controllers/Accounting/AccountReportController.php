<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Inertia\Response;

class AccountReportController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function balanceSheet(Request $request): Response
    {
        $this->authorize('viewFinancialReports');

        $result = $this->accountingService->getBalanceSheet($request->only(['property_id', 'as_of_date']));

        return $this->renderInertia('Accounting/Reports/BalanceSheet', [
            'data' => $result['data'] ?? [],
            'filters' => $request->only(['property_id', 'as_of_date']),
        ]);
    }

    public function profitLoss(Request $request): Response
    {
        $this->authorize('viewFinancialReports');

        $result = $this->accountingService->getProfitAndLoss($request->only(['property_id', 'start_date', 'end_date']));

        return $this->renderInertia('Accounting/Reports/ProfitLoss', [
            'data' => $result['data'] ?? [],
            'filters' => $request->only(['property_id', 'start_date', 'end_date']),
        ]);
    }

    public function trialBalance(Request $request): Response
    {
        $this->authorize('viewFinancialReports');

        $result = $this->accountingService->getTrialBalance($request->only(['property_id', 'as_of_date']));

        return $this->renderInertia('Accounting/Reports/TrialBalance', [
            'data' => $result['data'] ?? [],
            'filters' => $request->only(['property_id', 'as_of_date']),
        ]);
    }

    public function cashFlow(Request $request): Response
    {
        $this->authorize('viewFinancialReports');

        $result = $this->accountingService->getCashFlow($request->only(['property_id', 'start_date', 'end_date']));

        return $this->renderInertia('Accounting/Reports/CashFlow', [
            'data' => $result['data'] ?? [],
            'filters' => $request->only(['property_id', 'start_date', 'end_date']),
        ]);
    }
}
