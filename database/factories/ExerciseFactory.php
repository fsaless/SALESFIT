<?php

namespace Database\Factories;

use App\Models\Exercise;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExerciseFactory extends Factory
{
    protected $model = Exercise::class;

    public function definition(): array
    {
        $muscleGroups = [
            'Peito', 'Costas', 'Ombros', 'Bíceps', 'Tríceps',
            'Quadríceps', 'Posterior', 'Glúteos', 'Panturrilha',
            'Abdômen', 'Antebraço',
        ];

        return [
            'name'         => fake()->words(2, true),
            'muscle_group' => fake()->randomElement($muscleGroups),
            'description'  => fake()->sentence(),
            'sets'         => fake()->numberBetween(3, 5),
            'reps'         => (string) fake()->numberBetween(8, 15),
            'rest_seconds' => fake()->randomElement([60, 90, 120]),
            'image'        => null,
            'image_start'  => null,
            'image_peak'   => null,
        ];
    }
}
