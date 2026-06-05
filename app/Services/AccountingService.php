<?php

namespace App\Services;

use App\Repositories\JournalEntryRepository;
use App\Repositories\ChartOfAccountRepository;
use App\Repositories\InvoiceRepository;
use Illuminate\Support\Str;

class AccountingService extends BaseService
{
    public function __construct(
        protected JournalEntryRepository $journalRepo,
        protected ChartOfAccountRepository $coaRepo,
        protected InvoiceRepository $invoiceRepo,
    ) {}

    public function createJournalEntry(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $entry = $this->journalRepo->create([
                'property_id'    => $data['property_id'],
                'entry_number'   => $data['entry_number'] ?? ('JE-' . strtoupper(Str::random(8))),
                'entry_date'     => $data['entry_date'],
                'type'           => $data['type'] ?? 'general',
                'reference_type' => $data['reference_type'] ?? null,
                'reference_id'   => $data['reference_id'] ?? null,
                'description'    => $data['description'],
                'status'         => 'draft',
                'created_by'     => auth()->id(),
            ]);

            $debitTotal  = 0;
            $creditTotal = 0;

            foreach ($data['lines'] as $line) {
                $entry->lines()->create([
                    'account_id'     => $line['account_id'],
                    'debit_amount'   => $line['debit'] ?? 0,
                    'credit_amount'  => $line['credit'] ?? 0,
                    'description'    => $line['description'] ?? null,
                ]);
                $debitTotal  += $line['debit'] ?? 0;
                $creditTotal += $line['credit'] ?? 0;
            }

            if (abs($debitTotal - $creditTotal) > 0.01) {
                return $this->error('Journal entry does not balance: Debits (' . $debitTotal . ') != Credits (' . $creditTotal . ')');
            }

            return $this->success($entry->load('lines.chartOfAccount'), 'Journal entry created');
        });
    }

    public function postJournalEntry($entryId): array
    {
        return $this->tryCatch(function () use ($entryId) {
            $entry = $this->journalRepo->update($entryId, ['status' => 'posted', 'posted_at' => now()]);
            return $this->success($entry, 'Journal entry posted successfully');
        });
    }

    public function generateBalanceSheet($propertyId, $date): array
    {
        return $this->tryCatch(function () use ($propertyId, $date) {
            $assets  = $this->coaRepo->findByField('property_id', $propertyId)->where('account_type', 'asset');
            $liabilities = $this->coaRepo->findByField('property_id', $propertyId)->where('account_type', 'liability');
            $equity  = $this->coaRepo->findByField('property_id', $propertyId)->where('account_type', 'equity');

            $totalAssets      = $assets->sum('current_balance');
            $totalLiabilities = $liabilities->sum('current_balance');
            $totalEquity      = $equity->sum('current_balance');

            return $this->success([
                'as_of_date'         => $date,
                'total_assets'       => $totalAssets,
                'total_liabilities'  => $totalLiabilities,
                'total_equity'       => $totalEquity,
                'liabilities_equity' => $totalLiabilities + $totalEquity,
                'assets'             => $assets,
                'liabilities'        => $liabilities,
                'equity'             => $equity,
            ]);
        });
    }

    public function generateProfitLoss($propertyId, $startDate, $endDate): array
    {
        return $this->tryCatch(function () use ($propertyId, $startDate, $endDate) {
            $invoices = $this->invoiceRepo->findByField('property_id', $propertyId)
                ->whereBetween('created_at', [$startDate, $endDate]);

            $revenue = $invoices->sum('total_due');
            $expenses = $this->journalRepo->findByDateRange($propertyId, $startDate, $endDate)
                ->load('lines.chartOfAccount')
                ->flatMap->lines
                ->filter(fn($l) => $l->chartOfAccount?->account_type === 'expense')
                ->sum('debit_amount');

            return $this->success([
                'period'      => ['start' => $startDate, 'end' => $endDate],
                'total_revenue' => $revenue,
                'total_expenses' => $expenses,
                'net_profit'  => $revenue - $expenses,
            ]);
        });
    }

    public function generateTrialBalance($propertyId, $date): array
    {
        return $this->tryCatch(function () use ($propertyId, $date) {
            $accounts = $this->coaRepo->findByField('property_id', $propertyId);
            $entries  = $this->journalRepo->findByDateRange($propertyId, $date, $date);

            $trialBalance = $accounts->map(function ($account) use ($entries) {
                $lines = $entries->flatMap->lines->where('account_id', $account->id);
                return [
                    'account_code' => $account->code,
                    'account_name' => $account->name,
                    'debit'        => $lines->sum('debit_amount'),
                    'credit'       => $lines->sum('credit_amount'),
                ];
            });

            return $this->success([
                'date'          => $date,
                'accounts'      => $trialBalance,
                'total_debits'  => $trialBalance->sum('debit'),
                'total_credits' => $trialBalance->sum('credit'),
            ]);
        });
    }

    public function calculateVat($amount, $vatRate): array
    {
        $vat     = $amount * ($vatRate / 100);
        $gross   = $amount + $vat;
        return $this->success([
            'net_amount' => $amount,
            'vat_rate'   => $vatRate,
            'vat_amount' => $vat,
            'gross_amount' => $gross,
        ]);
    }
}
