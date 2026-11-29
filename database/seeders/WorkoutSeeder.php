<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Workout;

class WorkoutSeeder extends Seeder
{
    /**
     * Cadastra a divisão semanal oficial do SALES FIT.
     */
    public function run(): void
    {
        $workouts = [
            [
                'name' => 'Quadríceps',
                'week_day' => 'Segunda-feira',
                'description' => 'Treino de membros inferiores com foco em quadríceps e panturrilha.',
                'is_rest_day' => false,
            ],
            [
                'name' => 'Peito + Tríceps + Ombro',
                'week_day' => 'Terça-feira',
                'description' => 'Treino de empurrar com foco em peito, tríceps e ombros.',
                'is_rest_day' => false,
            ],
            [
                'name' => 'Posterior de Coxa',
                'week_day' => 'Quarta-feira',
                'description' => 'Treino de membros inferiores com foco em posterior de coxa e panturrilha.',
                'is_rest_day' => false,
            ],
            [
                'name' => 'Costas + Bíceps',
                'week_day' => 'Quinta-feira',
                'description' => 'Treino de puxar com foco em costas e bíceps.',
                'is_rest_day' => false,
            ],
            [
                'name' => 'Glúteos',
                'week_day' => 'Sexta-feira',
                'description' => 'Treino de membros inferiores com foco em glúteos.',
                'is_rest_day' => false,
            ],
            [
                'name' => 'Descanso',
                'week_day' => 'Sábado',
                'description' => 'Dia de descanso e recuperação.',
                'is_rest_day' => true,
            ],
            [
                'name' => 'Descanso',
                'week_day' => 'Domingo',
                'description' => 'Dia de descanso e recuperação.',
                'is_rest_day' => true,
            ],
        ];

        foreach ($workouts as $data) {
            Workout::updateOrCreate(
                ['week_day' => $data['week_day']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'is_rest_day' => $data['is_rest_day'],
                ]
            );
        }
    }
}