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
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('madrasa_id')->constrained()->onDelete('cascade');
            $table->foreignUlid('academic_session_id')->constrained()->onDelete('cascade');
            $table->foreignUlid('fee_category_id')->constrained()->onDelete('cascade');
            $table->string('class_level')->nullable();
            $table->decimal('amount', 12, 2);
            $table->boolean('is_recurring')->default(false);
            $table->string('frequency')->nullable(); // monthly, yearly, one-time
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
};
