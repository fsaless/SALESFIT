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
        Schema::create('workout_exercise', function (Blueprint $table) {
            $table->id();

            $table->foreignId('workout_id')
                ->constrained('workouts')
                ->cascadeOnDelete();

            $table->foreignId('exercise_id')
                ->constrained('exercises')
                ->cascadeOnDelete();

            // Ordem do exercício dentro do treino.
            $table->unsignedSmallInteger('position')->default(0);

            // Valores específicos do exercício dentro deste treino.
            // Quando nulos, a view pode recorrer aos padrões da tabela exercises.
            $table->unsignedTinyInteger('sets')->nullable();
            $table->string('reps')->nullable();
            $table->unsignedSmallInteger('rest_seconds')->nullable();

            $table->timestamps();

            // Índices do relacionamento.
            $table->index('workout_id');
            $table->index('exercise_id');

            // Garante a ordenação por treino de forma eficiente.
            $table->index(['workout_id', 'position']);

            // Evita o mesmo exercício duplicado no mesmo treino.
            $table->unique(['workout_id', 'exercise_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workout_exercise');
    }
};