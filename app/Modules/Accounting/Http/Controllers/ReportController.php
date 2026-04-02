<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Accounting\Http\Requests\LedgerReportRequest;
use App\Modules\Accounting\Http\Requests\IncomeStatementRequest;
use App\Modules\Accounting\Http\Requests\TrialBalanceRequest;
use App\Modules\Accounting\Models\Account;
use App\Modules\Accounting\Models\JournalEntryLine;
use App\Modules\Accounting\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function ledger(LedgerReportRequest $request): View
    {
        $accountId = (int) $request->validated('account_id');
        $from = $request->validated('from');
        $to = $request->validated('to');

        $account = Account::query()->with('group')->findOrFail($accountId);

        $opening = JournalEntryLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->join('vouchers', 'vouchers.id', '=', 'journal_entries.voucher_id')
            ->where('journal_entry_lines.account_id', $accountId)
            ->where('vouchers.status', 'posted')
            ->when($from, fn ($q) => $q->whereDate('journal_entries.entry_date', '<', $from))
            ->selectRaw('COALESCE(SUM(journal_entry_lines.debit),0) as debit_sum, COALESCE(SUM(journal_entry_lines.credit),0) as credit_sum')
            ->first();

        $openingBalance = (float) $opening->debit_sum - (float) $opening->credit_sum;

        $lines = JournalEntryLine::query()
            ->with(['account'])
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->join('vouchers', 'vouchers.id', '=', 'journal_entries.voucher_id')
            ->where('journal_entry_lines.account_id', $accountId)
            ->where('vouchers.status', 'posted')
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

        return view('accounting::reports.ledger', compact('account', 'lines', 'openingBalance', 'from', 'to'));
    }

    public function trialBalance(TrialBalanceRequest $request): View
    {
        $from = $request->validated('from');
        $to = $request->validated('to');

        $rows = JournalEntryLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->join('vouchers', 'vouchers.id', '=', 'journal_entries.voucher_id')
            ->join('accounts', 'accounts.id', '=', 'journal_entry_lines.account_id')
            ->join('account_groups', 'account_groups.id', '=', 'accounts.account_group_id')
            ->where('vouchers.status', 'posted')
            ->when($from, fn ($q) => $q->whereDate('journal_entries.entry_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('journal_entries.entry_date', '<=', $to))
            ->groupBy('accounts.id', 'accounts.code', 'accounts.name', 'account_groups.type')
            ->orderBy('account_groups.type')
            ->orderBy('accounts.code')
            ->selectRaw('
                accounts.id as account_id,
                accounts.code as account_code,
                accounts.name as account_name,
                account_groups.type as group_type,
                COALESCE(SUM(journal_entry_lines.debit),0) as debit_total,
                COALESCE(SUM(journal_entry_lines.credit),0) as credit_total
            ')
            ->get();

        $totalDebit = $rows->sum('debit_total');
        $totalCredit = $rows->sum('credit_total');

        return view('accounting::reports.trial-balance', compact('rows', 'from', 'to', 'totalDebit', 'totalCredit'));
    }

    public function incomeStatement(IncomeStatementRequest $request): View
    {
        $from = $request->validated('from');
        $to = $request->validated('to');

        $rows = JournalEntryLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->join('vouchers', 'vouchers.id', '=', 'journal_entries.voucher_id')
            ->join('accounts', 'accounts.id', '=', 'journal_entry_lines.account_id')
            ->join('account_groups', 'account_groups.id', '=', 'accounts.account_group_id')
            ->where('vouchers.status', 'posted')
            ->whereIn('account_groups.type', ['income', 'expense'])
            ->when($from, fn ($q) => $q->whereDate('journal_entries.entry_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('journal_entries.entry_date', '<=', $to))
            ->groupBy('accounts.id', 'accounts.code', 'accounts.name', 'account_groups.type')
            ->orderBy('account_groups.type')
            ->orderBy('accounts.code')
            ->selectRaw('
                accounts.id as account_id,
                accounts.code as account_code,
                accounts.name as account_name,
                account_groups.type as group_type,
                COALESCE(SUM(journal_entry_lines.debit),0) as debit_total,
                COALESCE(SUM(journal_entry_lines.credit),0) as credit_total
            ')
            ->get()
            ->map(function ($row) {
                // For income: credit - debit. For expense: debit - credit.
                $row->net = $row->group_type === 'income'
                    ? ((float) $row->credit_total - (float) $row->debit_total)
                    : ((float) $row->debit_total - (float) $row->credit_total);

                return $row;
            });

        $incomeRows = $rows->where('group_type', 'income')->values();
        $expenseRows = $rows->where('group_type', 'expense')->values();

        $totalIncome = $incomeRows->sum('net');
        $totalExpense = $expenseRows->sum('net');
        $surplus = $totalIncome - $totalExpense;

        return view('accounting::reports.income-statement', compact(
            'incomeRows',
            'expenseRows',
            'from',
            'to',
            'totalIncome',
            'totalExpense',
            'surplus',
        ));
    }
}

