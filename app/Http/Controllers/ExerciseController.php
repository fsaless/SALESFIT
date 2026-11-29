<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Workout;
use Illuminate\View\View;

/**
 * ExerciseController
 *
 * Tela de detalhes de um exercício no contexto de um treino específico
 * (Parte 2.3). Como um exercício pode aparecer em mais de um treino com
 * séries/repetições/descanso diferentes, a rota é aninhada:
 *
 *   /workouts/{workout}/exercises/{exercise}
 *
 * Os valores exibidos (séries, repetições, descanso) vêm do relacionamento
 * `workout_exercise` (pivot) — específicos daquele treino — e não do
 * cadastro global do exercício.
 */
class ExerciseController extends Controller
{
    /**
     * Mostra o detalhe de um exercício dentro de um treino.
     *
     * O exercício é validado como pertencente ao treino: se o exercício
     * não existir ou não fizer parte do treino informado, retorna 404.
     */
    public function show(Workout $workout, Exercise $exercise): View
    {
        // Recupera o exercício somente se ele pertencer a este treino,
        // já trazendo o pivot com os valores específicos (firstOrFail → 404).
        $exercise = $workout->exercises()
            ->where('exercises.id', $exercise->id)
            ->firstOrFail();

        return view('exercises.show', [
            'active'   => 'workouts',
            'workout'  => $workout,
            'exercise' => $exercise,
        ]);
    }
}