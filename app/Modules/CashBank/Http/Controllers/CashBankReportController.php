<?php

namespace App\Modules\CashBank\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Accounting\Models\JournalEntryLine;
use App\Modules\CashBank\Http\Requests\BankbookReportRequest;
use App\Modules\CashBank\Http\Requests\CashbookReportRequest;
use App\Modules\CashBank\Models\BankAccount;
use App\Modules\CashBank\Models\CashAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CashBankReportController extends Controller
{
    public function cashbook(CashbookReportRequest $request): View
    {
        $cashAccountId = $request->validated('cash_account_id');
        $from = $request->validated('from');
        $to = $request->validated('to');

        $cashAccounts = CashAccount::query()->where('is_active', true)->orderBy('code')->get();

        if (! $cashAccountId && $cashAccounts->isNotEmpty()) {
            $cashAccountId = $cashAccounts->first()->id;
        }

        $cashAccount = null;
        $openingBalance = 0.0;
        $lines = JournalEntryLine::query()->whereRaw('0 = 1')->paginate(50);

        if ($cashAccountId) {
            $cashAccount = CashAccount::query()->with('account')->findOrFail($cashAccountId);

            $opening = JournalEntryLine::query()
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->join('vouchers', 'vouchers.id', '=', 'journal_entries.voucher_id')
                ->where('vouchers.status', 'posted')
                ->where('journal_entry_lines.cash_account_id', $cashAccountId)
                ->when($from, fn ($q) => $q->whereDate('journal_entries.entry_date', '<', $from))
                ->selectRaw('COALESCE(SUM(journal_entry_lines.debit),0) as d, COALESCE(SUM(journal_entry_lines.credit),0) as c')
                ->first();

            $openingBalance = (float) $opening->d - (float) $opening->c;

            $lines = JournalEntryLine::query()
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->join('vouchers', 'vouchers.id', '=', 'journal_entries.voucher_id')
                ->where('vouchers.status', 'posted')
                ->where('journal_entry_lines.cash_account_id', $cashAccountId)
                ->when($from, fn ($q) => $q->whereDate('journal_entries.entry_date', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('journal_entries.entry_date', '<=', $to))
                ->orderBy('journal_entries.entry_date')
                ->orderBy('journal_entry_lines.id')
                ->select([
                    'journal_entry_lines.*',
                    DB::raw('journal_entries.entry_date as entry_date'),
                    DB::raw('vouchers.id as voucher_id'),
                    DB::raw('vouchers.voucher_no as voucher_no'),
                    DB::raw('vouchers.voucher_type as voucher_type'),
                    DB::raw('vouchers.narration as voucher_narration'),
                ])
                ->paginate(50)
                ->withQueryString();

            $first = $lines->first();
            $running = $openingBalance;
            if ($first) {
                $running += $this->sumNetDimensionInPeriodBefore(
                    'cash_account_id',
                    $cashAccountId,
                    $from,
                    $to,
                    (string) $first->entry_date,
                    (int) $first->id,
                );
            }
            foreach ($lines as $line) {
                $running += (float) $line->debit - (float) $line->credit;
                $line->running_balance = $running;
            }
        }

        return view('cashbank::reports.cashbook', compact(
            'cashAccounts',
            'cashAccount',
            'cashAccountId',
            'from',
            'to',
            'openingBalance',
            'lines',
        ));
    }

    public function bankbook(BankbookReportRequest $request): View
    {
        $bankAccountId = $request->validated('bank_account_id');
        $from = $request->validated('from');
        $to = $request->validated('to');

        $bankAccounts = BankAccount::query()->where('is_active', true)->orderBy('bank_name')->get();

        if (! $bankAccountId && $bankAccounts->isNotEmpty()) {
            $bankAccountId = $bankAccounts->first()->id;
        }

        $bankAccount = null;
        $openingBalance = 0.0;
        $lines = JournalEntryLine::query()->whereRaw('0 = 1')->paginate(50);

        if ($bankAccountId) {
            $bankAccount = BankAccount::query()->with('account')->findOrFail($bankAccountId);

            $opening = JournalEntryLine::query()
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->join('vouchers', 'vouchers.id', '=', 'journal_entries.voucher_id')
                ->where('vouchers.status', 'posted')
                ->where('journal_entry_lines.bank_account_id', $bankAccountId)
                ->when($from, fn ($q) => $q->whereDate('journal_entries.entry_date', '<', $from))
                ->selectRaw('COALESCE(SUM(journal_entry_lines.debit),0) as d, COALESCE(SUM(journal_entry_lines.credit),0) as c')
                ->first();

            $openingBalance = (float) $opening->d - (float) $opening->c;

            $lines = JournalEntryLine::query()
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->join('vouchers', 'vouchers.id', '=', 'journal_entries.voucher_id')
                ->where('vouchers.status', 'posted')
                ->where('journal_entry_lines.bank_account_id', $bankAccountId)
                ->when($from, fn ($q) => $q->whereDate('journal_entries.entry_date', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('journal_entries.entry_date', '<=', $to))
                ->orderBy('journal_entries.entry_date')
                ->orderBy('journal_entry_lines.id')
                ->select([
                    'journal_entry_lines.*',
                    DB::raw('journal_entries.entry_date as entry_date'),
                    DB::raw('vouchers.id as voucher_id'),
                    DB::raw('vouchers.voucher_no as voucher_no'),
                    DB::raw('vouchers.voucher_type as voucher_type'),
                    DB::raw('vouchers.narration as voucher_narration'),
                ])
                ->paginate(50)
                ->withQueryString();

            $first = $lines->first();
            $running = $openingBalance;
            if ($first) {
                $running += $this->sumNetDimensionInPeriodBefore(
                    'bank_account_id',
                    $bankAccountId,
                    $from,
                    $to,
                    (string) $first->entry_date,
                    (int) $first->id,
                );
            }
            foreach ($lines as $line) {
                $running += (float) $line->debit - (float) $line->credit;
                $line->running_balance = $running;
            }
        }

        return view('cashbank::reports.bankbook', compact(
            'bankAccounts',
            'bankAccount',
            'bankAccountId',
            'from',
            'to',
            'openingBalance',
            'lines',
        ));
    }

    /**
     * Net movement (debit - credit) for lines in the filtered period that sort strictly before (entryDate, lineId).
     */
    private function sumNetDimensionInPeriodBefore(
        string $column,
        int $dimensionId,
        ?string $from,
        ?string $to,
        string $entryDate,
        int $lineId,
    ): float {
        return (float) JournalEntryLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->join('vouchers', 'vouchers.id', '=', 'journal_entries.voucher_id')
            ->where('vouchers.status', 'posted')
            ->where("journal_entry_lines.{$column}", $dimensionId)
            ->when($from, fn ($q) => $q->whereDate('journal_entries.entry_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('journal_entries.entry_date', '<=', $to))
            ->where(function ($q) use ($entryDate, $lineId): void {
                $q->whereDate('journal_entries.entry_date', '<', $entryDate)
                    ->orWhere(function ($q2) use ($entryDate, $lineId): void {
                        $q2->whereDate('journal_entries.entry_date', '=', $entryDate)
                            ->where('journal_entry_lines.id', '<', $lineId);
                    });
            })
            ->selectRaw('COALESCE(SUM(journal_entry_lines.debit - journal_entry_lines.credit), 0) as net')
            ->value('net');
    }
}
