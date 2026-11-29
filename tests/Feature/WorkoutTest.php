<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workout;
use App\Models\WorkoutSession;
use App\Models\Exercise;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class WorkoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_workouts_page_is_public(): void
    {
        $response = $this->get('/workouts');
        $response->assertOk();
    }

    public function test_workout_detail_page_is_public(): void
    {
        $workout = Workout::factory()->create();

        $response = $this->get("/workouts/{$workout->id}");
        $response->assertOk();
    }

    public function test_exercise_detail_page_is_public(): void
    {
        $workout = Workout::factory()->create();
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        $response = $this->get("/workouts/{$workout->id}/exercises/{$exercise->id}");
        $response->assertOk();
    }

    public function test_start_workout_requires_authentication(): void
    {
        $workout = Workout::factory()->create();

        $response = $this->get("/workouts/{$workout->id}/start");
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_start_workout(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        $response = $this->actingAs($user)->get("/workouts/{$workout->id}/start");
        $response->assertOk();
        $response->assertSee('sf-start');
    }

    public function test_start_rest_day_workout_redirects(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['is_rest_day' => true, 'week_day' => 'Domingo']);

        $response = $this->actingAs($user)->get("/workouts/{$workout->id}/start");
        $response->assertRedirect();
    }

    public function test_start_workout_creates_session(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        $this->actingAs($user)->get("/workouts/{$workout->id}/start");

        $this->assertDatabaseHas('workout_sessions', [
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_start_workout_reuses_existing_in_progress_session(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        $session = WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now()->subMinutes(5),
        ]);

        $this->actingAs($user)->get("/workouts/{$workout->id}/start");

        $this->assertDatabaseCount('workout_sessions', 1);
        $this->assertDatabaseHas('workout_sessions', ['id' => $session->id]);
    }

    public function test_recent_session_is_reused(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        $session = WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now()->subMinutes(30),
        ]);

        $this->actingAs($user)->get("/workouts/{$workout->id}/start");

        $this->assertDatabaseCount('workout_sessions', 1);
        $this->assertDatabaseHas('workout_sessions', ['id' => $session->id]);
    }

    public function test_old_session_is_not_reused(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        $oldSession = WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now()->subHours(3),
        ]);

        $this->actingAs($user)->get("/workouts/{$workout->id}/start");

        $this->assertDatabaseCount('workout_sessions', 2);
        $this->assertDatabaseHas('workout_sessions', [
            'id' => $oldSession->id,
            'status' => 'in_progress',
        ]);
        $this->assertDatabaseHas('workout_sessions', [
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_boundary_session_is_not_reused(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        Carbon::setTestNow(now());

        $oldSession = WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now()->subHours(2),
        ]);

        $this->actingAs($user)->get("/workouts/{$workout->id}/start");

        $this->assertDatabaseCount('workout_sessions', 2);

        Carbon::setTestNow();
    }

    public function test_complete_session_requires_authentication(): void
    {
        $workout = Workout::factory()->create();
        $session = WorkoutSession::factory()->create([
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now()->subMinutes(30),
        ]);

        $response = $this->patch("/workouts/{$workout->id}/sessions/{$session->id}/complete");
        $response->assertStatus(302);
    }

    public function test_user_can_complete_own_session(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create();
        $session = WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now()->subMinutes(30),
        ]);

        $response = $this->actingAs($user)
            ->patchJson("/workouts/{$workout->id}/sessions/{$session->id}/complete");

        $response->assertOk();
        $response->assertJson(['ok' => true]);

        $session->refresh();
        $this->assertEquals('completed', $session->status);
        $this->assertNotNull($session->completed_at);
        $this->assertGreaterThan(0, $session->duration_seconds);
    }

    public function test_user_cannot_complete_other_users_session(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $workout = Workout::factory()->create();
        $session = WorkoutSession::factory()->create([
            'user_id' => $userB->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now()->subMinutes(30),
        ]);

        $response = $this->actingAs($userA)
            ->patchJson("/workouts/{$workout->id}/sessions/{$session->id}/complete");

        $response->assertStatus(404);
    }

    public function test_cannot_complete_already_completed_session(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create();
        $session = WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subHour(),
            'completed_at' => now()->subMinutes(30),
            'duration_seconds' => 1800,
        ]);

        $response = $this->actingAs($user)
            ->patchJson("/workouts/{$workout->id}/sessions/{$session->id}/complete");

        $response->assertStatus(422);
    }

    public function test_cannot_complete_session_from_different_workout(): void
    {
        $user = User::factory()->create();
        $workoutA = Workout::factory()->create();
        $workoutB = Workout::factory()->create();
        $session = WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workoutA->id,
            'status' => 'in_progress',
            'started_at' => now()->subMinutes(30),
        ]);

        $response = $this->actingAs($user)
            ->patchJson("/workouts/{$workoutB->id}/sessions/{$session->id}/complete");

        $response->assertStatus(403);
    }

    public function test_complete_flow_start_to_finish(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        // Start workout
        $startResponse = $this->actingAs($user)->get("/workouts/{$workout->id}/start");
        $startResponse->assertOk();

        $session = WorkoutSession::where('user_id', $user->id)
            ->where('workout_id', $workout->id)
            ->where('status', 'in_progress')
            ->first();

        $this->assertNotNull($session);

        // Simulate time passing
        $session->update(['started_at' => now()->subMinutes(30)]);

        // Complete session
        $completeResponse = $this->actingAs($user)
            ->patchJson("/workouts/{$workout->id}/sessions/{$session->id}/complete");

        $completeResponse->assertOk();
        $completeResponse->assertJson(['ok' => true]);

        $session->refresh();
        $this->assertEquals('completed', $session->status);
        $this->assertNotNull($session->completed_at);
        $this->assertGreaterThan(0, $session->duration_seconds);
    }

    public function test_multiple_exercises_provided_in_order(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);

        $ex1 = Exercise::factory()->create(['name' => 'Supino']);
        $ex2 = Exercise::factory()->create(['name' => 'Agachamento']);
        $ex3 = Exercise::factory()->create(['name' => 'Puxada']);

        $workout->exercises()->attach($ex1->id, ['position' => 3, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);
        $workout->exercises()->attach($ex2->id, ['position' => 1, 'sets' => 4, 'reps' => '8', 'rest_seconds' => 90]);
        $workout->exercises()->attach($ex3->id, ['position' => 2, 'sets' => 2, 'reps' => '12', 'rest_seconds' => 45]);

        $response = $this->actingAs($user)->get("/workouts/{$workout->id}/start");
        $response->assertOk();

        // First exercise shown in Blade should be position 1 (Agachamento)
        $response->assertSee('Agachamento');
        $response->assertSee('EXERCÍCIO 1 DE 3');

        // All 3 exercises should be in the data-exercises JSON
        $html = $response->getContent();
        $this->assertStringContainsString('Agachamento', $html);
        $this->assertStringContainsString('Puxada', $html);
        $this->assertStringContainsString('Supino', $html);
    }
}
