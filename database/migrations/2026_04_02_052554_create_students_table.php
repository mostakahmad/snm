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
        Schema::create('students', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('madrasa_id')->constrained()->onDelete('cascade');
            $table->foreignUlid('academic_session_id')->constrained()->onDelete('cascade');
            $table->string('student_uid')->unique(); // STU-2024-0001
            $table->string('name');
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->default('male');
            $table->string('class_level')->nullable();
            $table->string('section')->nullable();
            $table->string('program')->nullable();
            $table->boolean('is_boarder')->default(false);
            $table->boolean('is_transport')->default(false);
            $table->enum('status', ['active', 'inactive', 'transferred', 'graduated'])->default('active');
            $table->date('joined_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
