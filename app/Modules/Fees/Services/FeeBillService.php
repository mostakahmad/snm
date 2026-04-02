<?php

namespace App\Modules\Fees\Services;

use App\Modules\Fees\Models\FeeBill;
use App\Modules\Fees\Models\FeeBillItem;
use App\Support\NumberSeries\NumberSeries;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FeeBillService
{
    public function __construct(private readonly NumberSeries $numberSeries)
    {
    }

    /**
     * @param  array{student_id:int, guardian_id?:int|null, bill_date:string, period_key?:string|null, items: array<int, array{fee_category_id:int, amount:numeric, waiver_amount?:numeric, fine_amount?:numeric, description?:string|null}>}  $data
     */
    public function createDraft(array $data): FeeBill
    {
        return DB::transaction(function () use ($data): FeeBill {
            $billNo = $this->numberSeries->next('fee:bill', 'BILL', $data['bill_date']);

            $bill = FeeBill::query()->create([
                'bill_no' => $billNo,
                'student_id' => $data['student_id'],
                'guardian_id' => $data['guardian_id'] ?? null,
                'bill_date' => $data['bill_date'],
                'period_key' => $data['period_key'] ?? null,
                'status' => 'draft',
            ]);

            foreach ($data['items'] as $row) {
                $amount = (string) $row['amount'];
                $waiver = (string) ($row['waiver_amount'] ?? 0);
                $fine = (string) ($row['fine_amount'] ?? 0);
                $net = bcadd(bcsub($amount, $waiver, 2), $fine, 2);

                FeeBillItem::query()->create([
                    'fee_bill_id' => $bill->id,
                    'fee_category_id' => $row['fee_category_id'],
                    'amount' => $amount,
                    'waiver_amount' => $waiver,
                    'fine_amount' => $fine,
                    'net_amount' => $net,
                    'paid_amount' => '0',
                    'description' => $row['description'] ?? null,
                ]);
            }

            $this->recalculateTotals($bill->fresh('items'));

            return $bill->fresh('items');
        });
    }

    public function issue(FeeBill $bill): FeeBill
    {
        if ($bill->status !== 'draft') {
            throw new InvalidArgumentException('Only draft bills can be issued.');
        }

        $bill->status = 'issued';
        $bill->issued_at = now();
        $bill->save();

        $this->recalculateTotals($bill->fresh('items'));

        return $bill;
    }

    public function voidBill(FeeBill $bill): FeeBill
    {
        if (! in_array($bill->status, ['draft', 'issued'], true)) {
            throw new InvalidArgumentException('Bill cannot be voided in current status.');
        }

        if (bccomp((string) $bill->paid_total, '0', 2) > 0) {
            throw new InvalidArgumentException('Cannot void a bill with payments.');
        }

        $bill->status = 'void';
        $bill->save();

        return $bill;
    }

    public function recalculateTotals(FeeBill $bill): void
    {
        if ($bill->status === 'void') {
            return;
        }

        $bill->load('items');

        $subtotal = '0';
        $waiver = '0';
        $fine = '0';
        $net = '0';
        $paid = '0';

        foreach ($bill->items as $item) {
            $subtotal = bcadd($subtotal, (string) $item->amount, 2);
            $waiver = bcadd($waiver, (string) $item->waiver_amount, 2);
            $fine = bcadd($fine, (string) $item->fine_amount, 2);
            $net = bcadd($net, (string) $item->net_amount, 2);
            $paid = bcadd($paid, (string) $item->paid_amount, 2);
        }

        $due = bcsub($net, $paid, 2);

        $status = $bill->status;
        if (in_array($status, ['issued', 'partially_paid', 'paid'], true)) {
            if (bccomp($due, '0', 2) <= 0) {
                $status = 'paid';
            } elseif (bccomp($paid, '0', 2) > 0) {
                $status = 'partially_paid';
            } else {
                $status = 'issued';
            }
        }

        $bill->update([
            'subtotal' => $subtotal,
            'waiver_total' => $waiver,
            'fine_total' => $fine,
            'net_total' => $net,
            'paid_total' => $paid,
            'due_total' => $due,
            'status' => $status,
        ]);
    }
}
