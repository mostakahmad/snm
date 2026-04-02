<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guardian_student', function (Blueprint $table): void {
            $table->unsignedBigInteger('guardian_id');
            $table->unsignedBigInteger('student_id');

            $table->string('relation', 32)->nullable();
            $table->boolean('is_primary')->default(false);

            $table->timestamps();

            $table->primary(['guardian_id', 'student_id']);
            $table->index(['student_id']);

            $table->foreign('guardian_id')->references('id')->on('guardians');
            $table->foreign('student_id')->references('id')->on('students');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guardian_student');
    }
};

