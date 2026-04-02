<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table): void {
            $table->id();

            $table->unsignedBigInteger('madrasa_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('academic_session_id')->nullable();

            $table->string('student_uid', 32)->unique();
            $table->string('name');
            $table->date('dob')->nullable();
            $table->string('gender', 16)->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_boarding')->default(false);
            $table->boolean('uses_transport')->default(false);

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['madrasa_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

