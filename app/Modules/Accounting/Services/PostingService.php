<?php

namespace App\Modules\Accounting\Services;

use App\Modules\Accounting\Models\JournalEntry;
use App\Modules\Accounting\Models\Voucher;
use App\Support\NumberSeries\NumberSeries;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PostingService
{
    public function __construct(private readonly NumberSeries $numberSeries)
    {
    }

    /**
     * @param  array{
     *   voucher_type:string,
     *   voucher_date:string,
     *   narration?:string|null,
     *   source_module?:string|null,
     *   source_type?:string|null,
     *   source_id?:int|null,
     *   lines: array<int, array{
     *     account_id:int,
     *     debit?:numeric,
     *     credit?:numeric,
     *     narration?:string|null,
     *     fund_id?:int|null,
     *     student_id?:int|null,
     *     guardian_id?:int|null,
     *     employee_id?:int|null,
     *     cash_account_id?:int|null,
     *     bank_account_id?:int|null
     *   }>
     * } $payload
     */
    public function post(array $payload): Voucher
    {
        $lines = $payload['lines'] ?? [];
        if (! is_array($lines) || count($lines) < 2) {
            throw new InvalidArgumentException('At least two journal lines are required.');
        }

        $totals = $this->totals($lines);
        if (bccomp($totals['debit'], $totals['credit'], 2) !== 0) {
            throw new InvalidArgumentException('Journal entry must be balanced (total debit equals total credit).');
        }

        return DB::transaction(function () use ($payload, $lines): Voucher {
            $voucherDate = $payload['voucher_date'];
            $voucherType = $payload['voucher_type'];

            $voucherNo = $this->numberSeries->next(
                key: "voucher:{$voucherType}",
                prefix: strtoupper(substr($voucherType, 0, 3)),
                date: $voucherDate,
            );

            $voucher = Voucher::query()->create([
                'voucher_no' => $voucherNo,
                'voucher_type' => $voucherType,
                'voucher_date' => $voucherDate,
                'narration' => $payload['narration'] ?? null,
                'source_module' => $payload['source_module'] ?? null,
                'source_type' => $payload['source_type'] ?? null,
                'source_id' => $payload['source_id'] ?? null,
                'status' => 'posted',
                'posted_by' => Auth::id(),
                'posted_at' => now(),
            ]);

            $entry = JournalEntry::query()->create([
                'voucher_id' => $voucher->id,
                'entry_date' => $voucherDate,
                'status' => 'posted',
            ]);

            $normalized = array_map(function (array $line): array {
                $debit = (string) (Arr::get($line, 'debit', 0) ?: 0);
                $credit = (string) (Arr::get($line, 'credit', 0) ?: 0);

                if (bccomp($debit, '0', 2) < 0 || bccomp($credit, '0', 2) < 0) {
                    throw new InvalidArgumentException('Negative debit/credit is not allowed.');
                }

                if (bccomp($debit, '0', 2) > 0 && bccomp($credit, '0', 2) > 0) {
                    throw new InvalidArgumentException('A line cannot have both debit and credit.');
                }

                if (bccomp($debit, '0', 2) === 0 && bccomp($credit, '0', 2) === 0) {
                    throw new InvalidArgumentException('Each line must have a debit or credit amount.');
                }

                return [
                    'account_id' => (int) $line['account_id'],
                    'debit' => $debit,
                    'credit' => $credit,
                    'narration' => $line['narration'] ?? null,
                    'fund_id' => $line['fund_id'] ?? null,
                    'student_id' => $line['student_id'] ?? null,
                    'guardian_id' => $line['guardian_id'] ?? null,
                    'employee_id' => $line['employee_id'] ?? null,
                    'cash_account_id' => $line['cash_account_id'] ?? null,
                    'bank_account_id' => $line['bank_account_id'] ?? null,
                ];
            }, $lines);

            $entry->lines()->createMany($normalized);

            return $voucher->load('journalEntry.lines');
        });
    }

    /**
     * @param array<int, array{debit?:numeric, credit?:numeric}> $lines
     * @return array{debit:string, credit:string}
     */
    private function totals(array $lines): array
    {
        $debit = '0';
        $credit = '0';

        foreach ($lines as $line) {
            $debit = bcadd($debit, (string) ($line['debit'] ?? 0), 2);
            $credit = bcadd($credit, (string) ($line['credit'] ?? 0), 2);
        }

        return compact('debit', 'credit');
    }
}

