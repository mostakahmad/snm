<?php

namespace App\Modules\Fees\Services;

use App\Modules\Accounting\Models\Account;
use App\Modules\Accounting\Services\PostingService;
use App\Modules\Accounting\Services\ReversalService;
use App\Modules\CashBank\Models\BankAccount;
use App\Modules\CashBank\Models\CashAccount;
use App\Modules\Fees\Models\FeeBillItem;
use App\Modules\Fees\Models\FeePayment;
use App\Support\NumberSeries\NumberSeries;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FeePaymentService
{
    public function __construct(
        private readonly PostingService $posting,
        private readonly ReversalService $reversal,
        private readonly NumberSeries $numberSeries,
        private readonly FeeBillService $bills,
    ) {
    }

    /**
     * @param  array{
     *   student_id:int,
     *   guardian_id?:int|null,
     *   paid_on:string,
     *   payment_method:string,
     *   cash_account_id?:int|null,
     *   bank_account_id?:int|null,
     *   reference_no?:string|null,
     *   amount:numeric,
     *   narration?:string|null,
     *   allocations: array<int, array{fee_bill_item_id:int, amount:numeric}>
     * }  $data
     */
    public function recordPayment(array $data): FeePayment
    {
        return DB::transaction(function () use ($data): FeePayment {
            $amount = (string) $data['amount'];
            if (bccomp($amount, '0', 2) <= 0) {
                throw new InvalidArgumentException('Payment amount must be positive.');
            }

            $liquid = $this->resolveLiquidAccount(
                $data['cash_account_id'] ?? null,
                $data['bank_account_id'] ?? null,
            );

            $allocated = '0';
            $byCategory = [];

            foreach ($data['allocations'] as $row) {
                $item = FeeBillItem::query()->with(['bill', 'category.incomeAccount'])->findOrFail($row['fee_bill_item_id']);
                if ((int) $item->bill->student_id !== (int) $data['student_id']) {
                    throw new InvalidArgumentException('Bill item does not belong to the student.');
                }
                if (! in_array($item->bill->status, ['issued', 'partially_paid', 'paid'], true)) {
                    throw new InvalidArgumentException('Bill is not payable.');
                }

                $pay = (string) $row['amount'];
                if (bccomp($pay, '0', 2) <= 0) {
                    continue;
                }

                $due = $item->dueRemaining();
                if (bccomp($pay, $due, 2) > 0) {
                    throw new InvalidArgumentException("Allocation exceeds due for bill item #{$item->id}.");
                }

                $allocated = bcadd($allocated, $pay, 2);
                $incomeAccountId = (int) $item->category->income_account_id;
                $key = (string) $incomeAccountId;
                $byCategory[$key] = [
                    'income_account_id' => $incomeAccountId,
                    'amount' => bcadd($byCategory[$key]['amount'] ?? '0', $pay, 2),
                ];
            }

            if (bccomp($allocated, $amount, 2) > 0) {
                throw new InvalidArgumentException('Allocated amount cannot exceed payment amount.');
            }

            $advance = bcsub($amount, $allocated, 2);
            if (bccomp($advance, '0', 2) < 0) {
                throw new InvalidArgumentException('Allocated amount exceeds payment amount.');
            }

            $receiptNo = $this->numberSeries->next('fee:receipt', 'REC', $data['paid_on']);

            $lines = [];

            $lines[] = [
                'account_id' => $liquid['ledger_account_id'],
                'debit' => $amount,
                'credit' => 0,
                'narration' => 'Fee receipt '.$receiptNo,
                'student_id' => (int) $data['student_id'],
                'guardian_id' => $data['guardian_id'] ?? null,
                'cash_account_id' => $liquid['cash_account_id'],
                'bank_account_id' => $liquid['bank_account_id'],
            ];

            foreach ($byCategory as $bucket) {
                if (bccomp($bucket['amount'], '0', 2) <= 0) {
                    continue;
                }
                $lines[] = [
                    'account_id' => $bucket['income_account_id'],
                    'debit' => 0,
                    'credit' => $bucket['amount'],
                    'narration' => 'Fee income',
                    'student_id' => (int) $data['student_id'],
                    'guardian_id' => $data['guardian_id'] ?? null,
                ];
            }

            if (bccomp($advance, '0', 2) > 0) {
                $adv = Account::query()->where('code', 'ADV_REC')->first();
                if (! $adv) {
                    throw new InvalidArgumentException('Advance liability account (ADV_REC) is missing from chart of accounts.');
                }
                $lines[] = [
                    'account_id' => $adv->id,
                    'debit' => 0,
                    'credit' => $advance,
                    'narration' => 'Fee advance / prepayment',
                    'student_id' => (int) $data['student_id'],
                    'guardian_id' => $data['guardian_id'] ?? null,
                ];
            }

            $payment = FeePayment::query()->create([
                'receipt_no' => $receiptNo,
                'student_id' => $data['student_id'],
                'guardian_id' => $data['guardian_id'] ?? null,
                'paid_on' => $data['paid_on'],
                'payment_method' => $data['payment_method'],
                'cash_account_id' => $liquid['cash_account_id'],
                'bank_account_id' => $liquid['bank_account_id'],
                'reference_no' => $data['reference_no'] ?? null,
                'amount' => $amount,
                'advance_amount' => $advance,
                'status' => 'posted',
                'voucher_id' => null,
                'narration' => $data['narration'] ?? null,
            ]);

            $voucher = $this->posting->post([
                'voucher_type' => 'receipt',
                'voucher_date' => $data['paid_on'],
                'narration' => $data['narration'] ?? "Fee receipt {$receiptNo}",
                'source_module' => 'fees',
                'source_type' => FeePayment::class,
                'source_id' => $payment->id,
                'lines' => $lines,
            ]);

            $payment->update(['voucher_id' => $voucher->id]);

            foreach ($data['allocations'] as $row) {
                $pay = (string) $row['amount'];
                if (bccomp($pay, '0', 2) <= 0) {
                    continue;
                }
                $item = FeeBillItem::query()->findOrFail($row['fee_bill_item_id']);
                $item->paid_amount = bcadd((string) $item->paid_amount, $pay, 2);
                $item->save();

                $payment->billItems()->attach($item->id, ['amount_allocated' => $pay]);
                $this->bills->recalculateTotals($item->bill->fresh('items'));
            }

            return $payment->fresh(['voucher', 'student']);
        });
    }

    public function reversePayment(FeePayment $payment, ?string $reason = null): void
    {
        if ($payment->status !== 'posted' || ! $payment->voucher_id) {
            throw new InvalidArgumentException('Payment cannot be reversed.');
        }

        DB::transaction(function () use ($payment, $reason): void {
            $payment->load('billItems');
            $voucher = \App\Modules\Accounting\Models\Voucher::query()->findOrFail($payment->voucher_id);
            $this->reversal->reverse($voucher, $reason);

            foreach ($payment->billItems as $item) {
                $alloc = (string) $item->pivot->amount_allocated;
                $item->paid_amount = bcsub((string) $item->paid_amount, $alloc, 2);
                $item->save();
                $this->bills->recalculateTotals($item->bill->fresh('items'));
            }

            $payment->billItems()->detach();
            $payment->status = 'reversed';
            $payment->save();
        });
    }

    /**
     * @return array{ledger_account_id:int, cash_account_id:int|null, bank_account_id:int|null}
     */
    private function resolveLiquidAccount(?int $cashId, ?int $bankId): array
    {
        if ($cashId && $bankId) {
            throw new InvalidArgumentException('Select either cash or bank account, not both.');
        }
        if ($cashId) {
            $c = CashAccount::query()->findOrFail($cashId);

            return [
                'ledger_account_id' => (int) $c->account_id,
                'cash_account_id' => $c->id,
                'bank_account_id' => null,
            ];
        }
        if ($bankId) {
            $b = BankAccount::query()->findOrFail($bankId);

            return [
                'ledger_account_id' => (int) $b->account_id,
                'cash_account_id' => null,
                'bank_account_id' => $b->id,
            ];
        }

        throw new InvalidArgumentException('Select a cash account or bank account.');
    }
}
