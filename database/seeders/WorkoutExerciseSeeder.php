<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Workout;
use App\Models\Exercise;

class WorkoutExerciseSeeder extends Seeder
{
    /**
     * Associa cada exercício ao seu treino, preservando a ordem de execução
     * (position) e armazenando valores específicos de séries, repetições e
     * descanso para cada treino na tabela intermediária.
     */
    public function run(): void
    {
        // week_day => lista ordenada de [exercise_name, sets, reps, rest_seconds]
        $plan = [
            'Segunda-feira' => [
                ['Afundo', 3, '12', 60],
                ['Leg Press', 4, '10-12', 90],
                ['Cadeira Extensora', 3, '12-15', 45],
                ['Agachamento Búlgaro', 3, '10', 90],
                ['Cadeira Adutora', 3, '12-15', 45],
                ['Panturrilha', 4, '15-20', 30],
            ],
            'Terça-feira' => [
                ['Peitoral Voadora', 4, '10-12', 90],
                ['Supino Inclinado', 3, '10-12', 90],
                ['Crucifixo/Crossover', 3, '12-15', 45],
                ['Desenvolvimento de Ombro', 3, '10-12', 90],
                ['Elevação Lateral', 3, '12-15', 45],
                ['Tríceps na Polia', 3, '12-15', 45],
                ['Tríceps Francês', 3, '10-12', 60],
            ],
            'Quarta-feira' => [
                ['Mesa Flexora', 4, '10-12', 90],
                ['Stiff', 4, '10-12', 90],
                ['Cadeira Flexora', 3, '12-15', 45],
                ['Flexora Unilateral', 3, '12', 45],
                ['Panturrilha', 4, '15-20', 30],
            ],
            'Quinta-feira' => [
                ['Puxada Frontal', 4, '10-12', 90],
                ['Remada Curvada', 4, '10-12', 90],
                ['Remada Baixa', 3, '12-15', 60],
                ['Remada Cavalinho', 3, '10-12', 60],
                ['Rosca Direta', 3, '10-12', 60],
                ['Rosca Martelo', 3, '12', 45],
                ['Rosca Scott', 3, '10-12', 60],
            ],
            'Sexta-feira' => [
                ['Hip Thrust', 4, '10-12', 90],
                ['Agachamento Búlgaro', 3, '10-12', 60],
                ['Glúteo na Polia', 3, '12-15', 45],
                ['Cadeira Abdutora', 3, '15', 45],
            ],
        ];

        foreach ($plan as $weekDay => $exercises) {
            $workout = Workout::where('week_day', $weekDay)->firstOrFail();

            $sync = [];
            foreach ($exercises as $position => [$exerciseName, $sets, $reps, $restSeconds]) {
                $exercise = Exercise::where('name', $exerciseName)->firstOrFail();

                $sync[$exercise->id] = [
                    'position' => $position + 1,
                    'sets' => $sets,
                    'reps' => $reps,
                    'rest_seconds' => $restSeconds,
                ];
            }

            $workout->exercises()->sync($sync);
        }
    }
}