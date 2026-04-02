<?php

namespace App\Modules\Fees\Models;

use App\Modules\Accounting\Models\Voucher;
use App\Modules\CashBank\Models\BankAccount;
use App\Modules\CashBank\Models\CashAccount;
use App\Modules\Guardians\Models\Guardian;
use App\Modules\Students\Models\Student;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeePayment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'receipt_no',
        'student_id',
        'guardian_id',
        'paid_on',
        'payment_method',
        'cash_account_id',
        'bank_account_id',
        'reference_no',
        'amount',
        'advance_amount',
        'status',
        'voucher_id',
        'narration',
    ];

    protected function casts(): array
    {
        return [
            'paid_on' => 'date',
            'amount' => 'decimal:2',
            'advance_amount' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function guardian(): BelongsTo
    {
        return $this->belongsTo(Guardian::class);
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function billItems(): BelongsToMany
    {
        return $this->belongsToMany(FeeBillItem::class, 'fee_payment_allocations', 'fee_payment_id', 'fee_bill_item_id')
            ->withPivot('amount_allocated')
            ->withTimestamps();
    }
}
