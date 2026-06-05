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

        $result = $this->accountingService->generateBalanceSheet($request->input('property_id'), $request->input('as_of_date', now()));

        return $this->renderInertia('Accounting/Reports/BalanceSheet', [
            'data' => $result['data'] ?? [],
            'filters' => $request->only(['property_id', 'as_of_date']),
        ]);
    }

    public function profitLoss(Request $request): Response
    {
        $this->authorize('viewFinancialReports');

        $result = $this->accountingService->generateProfitLoss($request->input('property_id'), $request->input('start_date'), $request->input('end_date'));

        return $this->renderInertia('Accounting/Reports/ProfitLoss', [
            'data' => $result['data'] ?? [],
            'filters' => $request->only(['property_id', 'start_date', 'end_date']),
        ]);
    }

    public function trialBalance(Request $request): Response
    {
        $this->authorize('viewFinancialReports');

        $result = $this->accountingService->generateTrialBalance($request->input('property_id'), $request->input('as_of_date', now()));

        return $this->renderInertia('Accounting/Reports/TrialBalance', [
            'data' => $result['data'] ?? [],
            'filters' => $request->only(['property_id', 'as_of_date']),
        ]);
    }

    public function cashFlow(Request $request): Response
    {
        $this->authorize('viewFinancialReports');

        $result = $this->accountingService->generateTrialBalance($request->input('property_id'), $request->input('end_date', now()));

        return $this->renderInertia('Accounting/Reports/CashFlow', [
            'data' => $result['data'] ?? [],
            'filters' => $request->only(['property_id', 'start_date', 'end_date']),
        ]);
    }

    public function vatReport(Request $request): Response
    {
        $this->authorize('viewFinancialReports');

        $vatRate = $request->input('vat_rate', 15);
        $totalSales = $request->input('total_sales', 0);
        $result = $this->accountingService->calculateVat($totalSales, $vatRate);

        return $this->renderInertia('Accounting/Reports/VatReport', [
            'data' => $result['data'] ?? $result,
            'filters' => $request->only(['property_id', 'start_date', 'end_date', 'vat_rate']),
        ]);
    }
}
