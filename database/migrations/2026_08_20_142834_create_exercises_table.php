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
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('muscle_group');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('sets')->default(0);
            // Repetições em texto para permitir faixas/formatos como "8-12" ou "15".
            $table->string('reps')->nullable();
            $table->unsignedSmallInteger('rest_seconds')->default(60);
            // Preparado para receber imagens em public/images/exercises/nome-do-exercicio.webp
            $table->string('image')->nullable();

            $table->timestamps();

            // Índice para consultas por grupo muscular.
            $table->index('muscle_group');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};