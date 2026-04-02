<?php

namespace App\Modules\Fees\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeBillItem extends Model
{
    protected $fillable = [
        'fee_bill_id',
        'fee_category_id',
        'amount',
        'waiver_amount',
        'fine_amount',
        'net_amount',
        'paid_amount',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'waiver_amount' => 'decimal:2',
            'fine_amount' => 'decimal:2',
            'net_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(FeeBill::class, 'fee_bill_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(FeeCategory::class, 'fee_category_id');
    }

    public function dueRemaining(): string
    {
        $net = (string) $this->net_amount;
        $paid = (string) $this->paid_amount;

        return bcsub($net, $paid, 2);
    }
}
