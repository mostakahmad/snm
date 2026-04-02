<?php

namespace App\Modules\CashBank\Services;

use App\Modules\Accounting\Services\PostingService;
use App\Modules\CashBank\Models\AccountTransfer;
use App\Modules\CashBank\Models\BankAccount;
use App\Modules\CashBank\Models\CashAccount;
use App\Support\NumberSeries\NumberSeries;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TransferService
{
    public function __construct(
        private readonly PostingService $posting,
        private readonly NumberSeries $numberSeries,
    ) {
    }

    public function createAndPost(array $data): AccountTransfer
    {
        return DB::transaction(function () use ($data): AccountTransfer {
            $fromCash = isset($data['from_cash_account_id']) ? CashAccount::query()->find($data['from_cash_account_id']) : null;
            $fromBank = isset($data['from_bank_account_id']) ? BankAccount::query()->find($data['from_bank_account_id']) : null;
            $toCash = isset($data['to_cash_account_id']) ? CashAccount::query()->find($data['to_cash_account_id']) : null;
            $toBank = isset($data['to_bank_account_id']) ? BankAccount::query()->find($data['to_bank_account_id']) : null;

            $fromCount = ($fromCash ? 1 : 0) + ($fromBank ? 1 : 0);
            $toCount = ($toCash ? 1 : 0) + ($toBank ? 1 : 0);

            if ($fromCount !== 1 || $toCount !== 1) {
                throw new InvalidArgumentException('Transfer must have exactly one source and one destination account.');
            }

            $fromAccountId = $fromCash?->account_id ?? $fromBank?->account_id;
            $toAccountId = $toCash?->account_id ?? $toBank?->account_id;

            if (! $fromAccountId || ! $toAccountId) {
                throw new InvalidArgumentException('Linked ledger accounts are required for transfer posting.');
            }

            $transferNo = $this->numberSeries->next('cashbank:transfer', 'TRF', $data['transfer_date']);

            $transfer = AccountTransfer::query()->create([
                'transfer_no' => $transferNo,
                'transfer_date' => $data['transfer_date'],
                'from_cash_account_id' => $fromCash?->id,
                'from_bank_account_id' => $fromBank?->id,
                'to_cash_account_id' => $toCash?->id,
                'to_bank_account_id' => $toBank?->id,
                'amount' => (string) $data['amount'],
                'reference_no' => $data['reference_no'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'status' => 'posted',
                'created_by' => Auth::id(),
            ]);

            $voucher = $this->posting->post([
                'voucher_type' => 'contra',
                'voucher_date' => $data['transfer_date'],
                'narration' => trim("Transfer {$transferNo}".(($data['remarks'] ?? null) ? " - {$data['remarks']}" : '')),
                'source_module' => 'cashbank',
                'source_type' => AccountTransfer::class,
                'source_id' => $transfer->id,
                'lines' => [
                    [
                        'account_id' => $toAccountId,
                        'debit' => $data['amount'],
                        'credit' => 0,
                        'cash_account_id' => $toCash?->id,
                        'bank_account_id' => $toBank?->id,
                    ],
                    [
                        'account_id' => $fromAccountId,
                        'debit' => 0,
                        'credit' => $data['amount'],
                        'cash_account_id' => $fromCash?->id,
                        'bank_account_id' => $fromBank?->id,
                    ],
                ],
            ]);

            $transfer->voucher_id = $voucher->id;
            $transfer->save();

            return $transfer->load(['fromCashAccount', 'fromBankAccount', 'toCashAccount', 'toBankAccount', 'voucher']);
        });
    }
}

