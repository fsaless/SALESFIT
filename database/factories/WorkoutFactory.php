<?php

namespace Database\Factories;

use App\Models\Workout;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkoutFactory extends Factory
{
    protected $model = Workout::class;

    public function definition(): array
    {
        $days = [
            'Segunda-feira',
            'Terça-feira',
            'Quarta-feira',
            'Quinta-feira',
            'Sexta-feira',
            'Sábado',
            'Domingo',
        ];

        return [
            'name'         => fake()->words(2, true),
            'week_day'     => fake()->randomElement($days),
            'description'  => fake()->sentence(),
            'is_rest_day'  => false,
        ];
    }

    public function restDay(): static
    {
        return $this->state(fn () => [
            'is_rest_day' => true,
            'week_day'    => 'Domingo',
        ]);
    }
}
