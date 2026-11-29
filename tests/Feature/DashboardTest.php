<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workout;
use App\Models\WorkoutSession;
use App\Models\Exercise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_sees_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');
        $response->assertOk();
    }

    public function test_user_without_sessions_sees_zero_stats(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');
        $response->assertOk();
        $response->assertSee('0min');
    }

    public function test_user_with_completed_session_sees_stats(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subHour(),
            'completed_at' => now(),
            'duration_seconds' => 3600,
        ]);

        $response = $this->actingAs($user)->get('/');
        $response->assertOk();
        $response->assertSee('1/1');
    }

    public function test_user_with_multiple_completed_sessions(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        for ($i = 0; $i < 3; $i++) {
            WorkoutSession::factory()->create([
                'user_id' => $user->id,
                'workout_id' => $workout->id,
                'status' => 'completed',
                'started_at' => now()->subHours(3 - $i),
                'completed_at' => now()->subHours(2 - $i),
                'duration_seconds' => 1800 + ($i * 600),
            ]);
        }

        $response = $this->actingAs($user)->get('/');
        $response->assertOk();
        $response->assertSee('Total de treinos');
    }

    public function test_user_with_in_progress_session_sees_banner(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        $session = WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/');
        $response->assertOk();
        $response->assertSee('Treino em andamento');
    }

    public function test_user_without_completed_sessions_sees_empty_state(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');
        $response->assertOk();
        $response->assertSee('Comece sua semana!');
    }

    public function test_dashboard_isolation_between_users(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        // User A: 2 sessions
        WorkoutSession::factory()->count(2)->create([
            'user_id' => $userA->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subHours(2),
            'completed_at' => now()->subHour(),
            'duration_seconds' => 3600,
        ]);

        // User B: 5 sessions
        WorkoutSession::factory()->count(5)->create([
            'user_id' => $userB->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subMinutes(90),
            'completed_at' => now()->subMinutes(30),
            'duration_seconds' => 3600,
        ]);

        $responseA = $this->actingAs($userA)->get('/');
        $responseA->assertOk();
        $responseA->assertSee('2/');

        $responseB = $this->actingAs($userB)->get('/');
        $responseB->assertOk();
        $responseB->assertSee('5/');
    }
}
