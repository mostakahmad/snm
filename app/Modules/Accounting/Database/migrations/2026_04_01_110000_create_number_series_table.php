<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('number_series', function (Blueprint $table): void {
            $table->id();

            $table->string('series_key', 64);
            $table->string('series_date', 8); // YYYYMMDD
            $table->unsignedBigInteger('current_value')->default(0);

            $table->timestamps();

            $table->unique(['series_key', 'series_date']);
            $table->index(['series_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('number_series');
    }
};

