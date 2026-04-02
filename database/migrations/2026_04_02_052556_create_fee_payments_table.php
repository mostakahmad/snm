<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fee_payments', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('madrasa_id')->constrained()->onDelete('cascade');
            $table->foreignUlid('student_id')->constrained()->onDelete('cascade');
            $table->foreignUlid('fee_bill_id')->constrained()->onDelete('cascade'); // can be nullable if one payment for multiple bills, but keeping it simple for now
            $table->string('receipt_number')->unique();
            $table->date('payment_date');
            $table->decimal('amount', 12, 2);
            $table->string('payment_method')->default('cash'); // cash, bank, mobile
            $table->foreignUlid('account_id')->nullable()->constrained(); // linked to cash/bank account
            $table->string('transaction_id')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_payments');
    }
};
