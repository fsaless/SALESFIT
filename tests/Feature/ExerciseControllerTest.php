<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\Workout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExerciseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_exercise_detail_page_is_public(): void
    {
        $workout = Workout::factory()->create();
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise);

        $response = $this->get(route('exercises.show', [$workout, $exercise]));
        $response->assertOk();
    }

    public function test_exercise_not_in_workout_returns_404(): void
    {
        $workout = Workout::factory()->create();
        $exercise = Exercise::factory()->create();

        $response = $this->get(route('exercises.show', [$workout, $exercise]));
        $response->assertNotFound();
    }

    public function test_nonexistent_exercise_returns_404(): void
    {
        $workout = Workout::factory()->create();

        $response = $this->get(route('exercises.show', [$workout, 99999]));
        $response->assertNotFound();
    }

    public function test_exercise_detail_shows_exercise_name(): void
    {
        $workout = Workout::factory()->create();
        $exercise = Exercise::factory()->create(['name' => 'Supino Reto']);
        $workout->exercises()->attach($exercise);

        $response = $this->get(route('exercises.show', [$workout, $exercise]));
        $response->assertOk();
        $response->assertSee('Supino Reto');
    }
}
