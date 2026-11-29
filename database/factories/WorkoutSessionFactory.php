<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Workout;
use App\Models\WorkoutSession;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkoutSessionFactory extends Factory
{
    protected $model = WorkoutSession::class;

    public function definition(): array
    {
        $started = fake()->dateTimeThisMonth();

        return [
            'user_id'          => User::factory(),
            'workout_id'       => Workout::factory(),
            'started_at'       => $started,
            'completed_at'     => null,
            'duration_seconds' => null,
            'status'           => 'in_progress',
        ];
    }

    public function completed(): static
    {
        return $this->state(function () {
            $started = fake()->dateTimeThisMonth();
            $completed = (clone $started)->modify('+' . rand(1800, 5400) . 'seconds');

            return [
                'started_at'       => $started,
                'completed_at'     => $completed,
                'duration_seconds' => $started->diffInSeconds($completed),
                'status'           => 'completed',
            ];
        });
    }

    public function inProgress(): static
    {
        return $this->state(fn () => [
            'status' => 'in_progress',
        ]);
    }
}
