<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_accounts', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('madrasa_id')->nullable();
            $table->string('name');
            $table->string('code', 32)->unique();
            $table->unsignedBigInteger('account_id'); // links to Accounting account
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('account_id')->references('id')->on('accounts');
            $table->index(['madrasa_id', 'is_active']);
        });

        Schema::create('bank_accounts', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('madrasa_id')->nullable();
            $table->string('bank_name');
            $table->string('account_name');
            $table->string('account_no');
            $table->string('branch_name')->nullable();
            $table->unsignedBigInteger('account_id'); // links to Accounting account
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('account_id')->references('id')->on('accounts');
            $table->index(['madrasa_id', 'is_active']);
        });

        Schema::create('account_transfers', function (Blueprint $table): void {
            $table->id();
            $table->string('transfer_no', 64)->unique();
            $table->date('transfer_date');

            $table->unsignedBigInteger('from_cash_account_id')->nullable();
            $table->unsignedBigInteger('from_bank_account_id')->nullable();
            $table->unsignedBigInteger('to_cash_account_id')->nullable();
            $table->unsignedBigInteger('to_bank_account_id')->nullable();

            $table->decimal('amount', 14, 2);
            $table->string('reference_no', 64)->nullable();
            $table->text('remarks')->nullable();

            $table->unsignedBigInteger('voucher_id')->nullable(); // contra voucher
            $table->string('status', 16)->default('posted'); // posted/reversed

            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('from_cash_account_id')->references('id')->on('cash_accounts');
            $table->foreign('from_bank_account_id')->references('id')->on('bank_accounts');
            $table->foreign('to_cash_account_id')->references('id')->on('cash_accounts');
            $table->foreign('to_bank_account_id')->references('id')->on('bank_accounts');
            $table->foreign('voucher_id')->references('id')->on('vouchers');

            $table->index(['transfer_date']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_transfers');
        Schema::dropIfExists('bank_accounts');
        Schema::dropIfExists('cash_accounts');
    }
};

