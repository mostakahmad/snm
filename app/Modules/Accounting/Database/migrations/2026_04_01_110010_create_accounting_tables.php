<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_groups', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('code', 32)->unique();
            $table->string('type', 16); // asset/liability/equity/income/expense
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->timestamps();

            $table->index(['type']);
        });

        Schema::create('accounts', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('account_group_id');
            $table->string('name');
            $table->string('code', 32)->unique();
            $table->boolean('is_active')->default(true);
            $table->boolean('requires_fund')->default(false);
            $table->timestamps();

            $table->foreign('account_group_id')->references('id')->on('account_groups');
            $table->index(['is_active']);
        });

        Schema::create('vouchers', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('madrasa_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();

            $table->string('voucher_no', 64)->unique();
            $table->string('voucher_type', 16); // receipt/payment/journal/contra
            $table->date('voucher_date');
            $table->text('narration')->nullable();

            $table->string('source_module', 32)->nullable();
            $table->string('source_type')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();

            $table->string('status', 16)->default('posted'); // draft/posted/reversed/void
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->timestamp('posted_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['voucher_date', 'voucher_type']);
            $table->index(['source_module', 'source_type', 'source_id']);
        });

        Schema::create('journal_entries', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('voucher_id')->unique();
            $table->date('entry_date');
            $table->string('status', 16)->default('posted'); // posted/reversed
            $table->timestamps();

            $table->foreign('voucher_id')->references('id')->on('vouchers');
            $table->index(['entry_date']);
        });

        Schema::create('journal_entry_lines', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('journal_entry_id');
            $table->unsignedBigInteger('account_id');

            $table->decimal('debit', 14, 2)->default(0);
            $table->decimal('credit', 14, 2)->default(0);
            $table->text('narration')->nullable();

            // Dimensions (nullable; filled by finance modules)
            $table->unsignedBigInteger('fund_id')->nullable();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->unsignedBigInteger('guardian_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('cash_account_id')->nullable();
            $table->unsignedBigInteger('bank_account_id')->nullable();

            $table->timestamps();

            $table->foreign('journal_entry_id')->references('id')->on('journal_entries');
            $table->foreign('account_id')->references('id')->on('accounts');

            $table->index(['account_id']);
            $table->index(['fund_id']);
            $table->index(['student_id']);
            $table->index(['employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_entry_lines');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('account_groups');
    }
};

