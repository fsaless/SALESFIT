<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workout;
use App\Models\WorkoutSession;
use App\Models\Exercise;
use App\Support\SessionStatsHelper;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Parte49Test extends TestCase
{
    use RefreshDatabase;

    // ── H-01: findOrCreateInProgress race condition ──

    public function test_find_or_create_reuses_recent_session(): void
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

        $result = WorkoutSession::findOrCreateInProgress($workout, $user->id);

        $this->assertEquals($session->id, $result->id);
        $this->assertEquals(1, WorkoutSession::where('workout_id', $workout->id)->where('user_id', $user->id)->count());
    }

    public function test_find_or_create_at_exactly_2_hours_boundary(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        $session = WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now()->subMinutes(119),
        ]);

        $result = WorkoutSession::findOrCreateInProgress($workout, $user->id);

        $this->assertEquals($session->id, $result->id);
    }

    public function test_find_or_create_expired_session_is_removed(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        $expiredSession = WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now()->subHours(3),
        ]);

        $result = WorkoutSession::findOrCreateInProgress($workout, $user->id);

        $this->assertNotEquals($expiredSession->id, $result->id);
        $this->assertEquals('in_progress', $result->status);

        $expiredSession->refresh();
        $this->assertNotNull($expiredSession->deleted_at);
    }

    public function test_find_or_create_expired_session_not_left_as_in_progress(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'in_progress',
            'started_at' => now()->subHours(3),
        ]);

        WorkoutSession::findOrCreateInProgress($workout, $user->id);

        $inProgressCount = WorkoutSession::where('user_id', $user->id)
            ->where('workout_id', $workout->id)
            ->where('status', 'in_progress')
            ->count();

        $this->assertEquals(1, $inProgressCount);
    }

    // ── M-04: averageDuration ──

    public function test_average_duration_zero_sessions(): void
    {
        $user = User::factory()->create();

        $result = SessionStatsHelper::averageDuration($user->id);

        $this->assertEquals(0, $result);
    }

    public function test_average_duration_one_session(): void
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

        $result = SessionStatsHelper::averageDuration($user->id);

        $this->assertEquals(3600, $result);
    }

    public function test_average_duration_multiple_sessions(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subHours(3),
            'completed_at' => now()->subHours(2),
            'duration_seconds' => 3600,
        ]);

        WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subHour(),
            'completed_at' => now(),
            'duration_seconds' => 1800,
        ]);

        $result = SessionStatsHelper::averageDuration($user->id);

        $this->assertEquals(2700, $result);
    }

    // ── M-05: weeklyStats ──

    public function test_weekly_stats_returns_correct_structure(): void
    {
        $user = User::factory()->create();

        $result = SessionStatsHelper::weeklyStats($user->id);

        $this->assertArrayHasKey('totalCompleted', $result);
        $this->assertArrayHasKey('totalTimeSeconds', $result);
        $this->assertArrayHasKey('completedThisWeek', $result);
        $this->assertArrayHasKey('weekStart', $result);
        $this->assertArrayHasKey('weekEnd', $result);
        $this->assertEquals(0, $result['totalCompleted']);
        $this->assertEquals(0, $result['totalTimeSeconds']);
        $this->assertEquals(0, $result['completedThisWeek']);
    }

    public function test_weekly_stats_counts_correctly(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subHours(3),
            'completed_at' => now()->subHours(2),
            'duration_seconds' => 3600,
        ]);

        WorkoutSession::factory()->create([
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subHour(),
            'completed_at' => now(),
            'duration_seconds' => 1800,
        ]);

        $result = SessionStatsHelper::weeklyStats($user->id);

        $this->assertEquals(2, $result['totalCompleted']);
        $this->assertEquals(5400, $result['totalTimeSeconds']);
        $this->assertEquals(2, $result['completedThisWeek']);
    }

    // ── M-03: Dashboard buildTodayWorkout ──

    public function test_dashboard_shows_correct_exercise_and_set_counts(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create([
            'week_day' => now()->locale('pt_BR')->isoFormat('dddd'),
            'is_rest_day' => false,
        ]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 4, 'reps' => '10', 'rest_seconds' => 60]);

        $response = $this->actingAs($user)->get('/');
        $response->assertOk();
        $response->assertSee('4');
    }

    // ── M-10: Logout ──

    public function test_logout_uses_post_method(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');
        $response->assertOk();
        $response->assertSee('method="POST"', false);
    }

    public function test_logout_works_and_deauthenticates(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');
        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_logout_sidebar_has_button_element(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');
        $response->assertOk();
        $response->assertSee('type="submit"', false);
        $response->assertSee('sf-logout-btn', false);
    }
}
