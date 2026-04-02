<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name');
            $table->boolean('is_recurring')->default(false);
            $table->decimal('default_amount', 14, 2)->nullable();
            $table->unsignedBigInteger('income_account_id');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('income_account_id')->references('id')->on('accounts');
        });

        Schema::create('student_fee_assignments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('fee_category_id');
            $table->decimal('amount', 14, 2);
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students');
            $table->foreign('fee_category_id')->references('id')->on('fee_categories');
            $table->index(['student_id', 'is_active']);
        });

        Schema::create('fee_bills', function (Blueprint $table): void {
            $table->id();
            $table->string('bill_no', 64)->unique();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('guardian_id')->nullable();
            $table->date('bill_date');
            $table->string('period_key', 16)->nullable();
            $table->string('status', 24)->default('draft'); // draft, issued, partially_paid, paid, void

            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('waiver_total', 14, 2)->default(0);
            $table->decimal('fine_total', 14, 2)->default(0);
            $table->decimal('net_total', 14, 2)->default(0);
            $table->decimal('paid_total', 14, 2)->default(0);
            $table->decimal('due_total', 14, 2)->default(0);

            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('student_id')->references('id')->on('students');
            $table->foreign('guardian_id')->references('id')->on('guardians');
            $table->index(['student_id', 'status']);
            $table->index(['bill_date']);
        });

        Schema::create('fee_bill_items', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('fee_bill_id');
            $table->unsignedBigInteger('fee_category_id');
            $table->decimal('amount', 14, 2);
            $table->decimal('waiver_amount', 14, 2)->default(0);
            $table->decimal('fine_amount', 14, 2)->default(0);
            $table->decimal('net_amount', 14, 2);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('fee_bill_id')->references('id')->on('fee_bills');
            $table->foreign('fee_category_id')->references('id')->on('fee_categories');
            $table->index(['fee_bill_id']);
        });

        Schema::create('fee_payments', function (Blueprint $table): void {
            $table->id();
            $table->string('receipt_no', 64)->unique();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('guardian_id')->nullable();
            $table->date('paid_on');
            $table->string('payment_method', 16); // cash, bank, mobile, other
            $table->unsignedBigInteger('cash_account_id')->nullable();
            $table->unsignedBigInteger('bank_account_id')->nullable();
            $table->string('reference_no', 64)->nullable();
            $table->decimal('amount', 14, 2);
            $table->decimal('advance_amount', 14, 2)->default(0);
            $table->string('status', 16)->default('posted'); // posted, reversed
            $table->unsignedBigInteger('voucher_id')->nullable();
            $table->text('narration')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('student_id')->references('id')->on('students');
            $table->foreign('guardian_id')->references('id')->on('guardians');
            $table->foreign('cash_account_id')->references('id')->on('cash_accounts');
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts');
            $table->foreign('voucher_id')->references('id')->on('vouchers');
            $table->index(['student_id', 'paid_on']);
            $table->index(['status']);
        });

        Schema::create('fee_payment_allocations', function (Blueprint $table): void {
            $table->unsignedBigInteger('fee_payment_id');
            $table->unsignedBigInteger('fee_bill_item_id');
            $table->decimal('amount_allocated', 14, 2);
            $table->timestamps();

            $table->primary(['fee_payment_id', 'fee_bill_item_id']);
            $table->foreign('fee_payment_id')->references('id')->on('fee_payments');
            $table->foreign('fee_bill_item_id')->references('id')->on('fee_bill_items');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_payment_allocations');
        Schema::dropIfExists('fee_payments');
        Schema::dropIfExists('fee_bill_items');
        Schema::dropIfExists('fee_bills');
        Schema::dropIfExists('student_fee_assignments');
        Schema::dropIfExists('fee_categories');
    }
};
