<?php

namespace App\Modules\Accounting\Services;

use App\Modules\Accounting\Models\Voucher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ReversalService
{
    public function __construct(private readonly PostingService $posting)
    {
    }

    public function reverse(Voucher $voucher, ?string $reason = null): Voucher
    {
        if ($voucher->status !== 'posted') {
            throw new InvalidArgumentException('Only posted vouchers can be reversed.');
        }

        $voucher->load('journalEntry.lines');

        return DB::transaction(function () use ($voucher, $reason): Voucher {
            $originalNo = $voucher->voucher_no;

            $reverseVoucher = $this->posting->post([
                'voucher_type' => $voucher->voucher_type,
                'voucher_date' => $voucher->voucher_date->toDateString(),
                'narration' => trim(($reason ? "Reversal of {$originalNo}: {$reason}" : "Reversal of {$originalNo}")),
                'source_module' => $voucher->source_module,
                'source_type' => $voucher->source_type,
                'source_id' => $voucher->source_id,
                'lines' => $voucher->journalEntry->lines->map(function ($line): array {
                    return [
                        'account_id' => $line->account_id,
                        'debit' => $line->credit,
                        'credit' => $line->debit,
                        'narration' => $line->narration,
                        'fund_id' => $line->fund_id,
                        'student_id' => $line->student_id,
                        'guardian_id' => $line->guardian_id,
                        'employee_id' => $line->employee_id,
                        'cash_account_id' => $line->cash_account_id,
                        'bank_account_id' => $line->bank_account_id,
                    ];
                })->all(),
            ]);

            $voucher->status = 'reversed';
            $voucher->posted_by = Auth::id() ?? $voucher->posted_by;
            $voucher->save();

            $voucher->journalEntry->status = 'reversed';
            $voucher->journalEntry->save();

            $reverseVoucher->narration = trim(($reverseVoucher->narration ?? '')." (Reverses {$originalNo})");
            $reverseVoucher->save();

            return $reverseVoucher;
        });
    }
}

