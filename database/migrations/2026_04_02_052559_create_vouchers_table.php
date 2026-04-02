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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('madrasa_id')->constrained()->onDelete('cascade');
            $table->foreignUlid('financial_period_id')->constrained()->onDelete('cascade');
            $table->string('voucher_number')->unique();
            $table->enum('voucher_type', ['receipt', 'payment', 'journal', 'contra']);
            $table->date('voucher_date');
            $table->decimal('total_amount', 15, 2);
            $table->text('narration')->nullable();
            $table->string('reference_type')->nullable(); // linked to fee_payment, donation etc.
            $table->ulid('reference_id')->nullable();
            $table->enum('status', ['draft', 'posted', 'reversed'])->default('posted');
            $table->timestamp('posted_at')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
