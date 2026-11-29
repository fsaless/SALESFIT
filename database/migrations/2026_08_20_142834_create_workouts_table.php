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
        Schema::create('workouts', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('week_day');
            $table->text('description')->nullable();
            $table->boolean('is_rest_day')->default(false);

            $table->timestamps();

            // Índice para consultas por dia da semana (dashboard e agenda).
            $table->index('week_day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workouts');
    }
};