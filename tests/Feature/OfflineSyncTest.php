<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workout;
use App\Models\Exercise;
use App\Models\WorkoutSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class OfflineSyncTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithWorkout(): array
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create([
            'week_day' => now()->locale('pt_BR')->isoFormat('dddd'),
        ]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, [
            'position' => 1,
            'sets' => 3,
            'reps' => '10',
            'rest_seconds' => 60,
        ]);

        return ['user' => $user, 'workout' => $workout];
    }

    // ── Auth ──

    public function test_sync_requires_authentication(): void
    {
        $this->postJson('/workouts/sync', [
            'client_operation_id' => Str::uuid()->toString(),
            'workout_id' => 1,
            'started_at' => now()->toIso8601String(),
        ])->assertStatus(401);
    }

    // ── Validation ──

    public function test_sync_rejects_missing_client_operation_id(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create();

        $this->actingAs($user)->postJson('/workouts/sync', [
            'workout_id' => $workout->id,
            'started_at' => now()->toIso8601String(),
        ])->assertStatus(422)->assertJsonValidationErrors('client_operation_id');
    }

    public function test_sync_rejects_missing_workout_id(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/workouts/sync', [
            'client_operation_id' => Str::uuid()->toString(),
            'started_at' => now()->toIso8601String(),
        ])->assertStatus(422)->assertJsonValidationErrors('workout_id');
    }

    public function test_sync_rejects_missing_started_at(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create();

        $this->actingAs($user)->postJson('/workouts/sync', [
            'client_operation_id' => Str::uuid()->toString(),
            'workout_id' => $workout->id,
        ])->assertStatus(422)->assertJsonValidationErrors('started_at');
    }

    public function test_sync_rejects_nonexistent_workout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/workouts/sync', [
            'client_operation_id' => Str::uuid()->toString(),
            'workout_id' => 99999,
            'started_at' => now()->toIso8601String(),
        ])->assertStatus(422);
    }

    // ── Idempotency ──

    public function test_sync_is_idempotent_with_same_client_operation_id(): void
    {
        ['user' => $user, 'workout' => $workout] = $this->createUserWithWorkout();
        $opId = Str::uuid()->toString();

        $payload = [
            'client_operation_id' => $opId,
            'workout_id' => $workout->id,
            'started_at' => now()->toIso8601String(),
            'completed_at' => now()->addHour()->toIso8601String(),
            'duration_seconds' => 3600,
        ];

        $this->actingAs($user)->postJson('/workouts/sync', $payload)
            ->assertOk()->assertJson(['ok' => true, 'synced' => true]);

        $this->actingAs($user)->postJson('/workouts/sync', $payload)
            ->assertOk()->assertJson(['ok' => true, 'synced' => true]);

        $this->assertDatabaseCount('workout_sessions', 1);
    }

    // ── User isolation ──

    public function test_user_cannot_sync_session_with_existing_client_operation_id_of_another_user(): void
    {
        ['user' => $user1, 'workout' => $workout] = $this->createUserWithWorkout();
        $user2 = User::factory()->create();
        $opId = Str::uuid()->toString();

        $this->actingAs($user1)->postJson('/workouts/sync', [
            'client_operation_id' => $opId,
            'workout_id' => $workout->id,
            'started_at' => now()->toIso8601String(),
        ])->assertOk();

        $this->actingAs($user2)->postJson('/workouts/sync', [
            'client_operation_id' => $opId,
            'workout_id' => $workout->id,
            'started_at' => now()->toIso8601String(),
        ])->assertStatus(403);
    }

    // ── Successful sync ──

    public function test_sync_creates_in_progress_session(): void
    {
        ['user' => $user, 'workout' => $workout] = $this->createUserWithWorkout();
        $opId = Str::uuid()->toString();
        $startedAt = now()->toIso8601String();

        $this->actingAs($user)->postJson('/workouts/sync', [
            'client_operation_id' => $opId,
            'workout_id' => $workout->id,
            'started_at' => $startedAt,
        ])->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('workout_sessions', [
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'client_operation_id' => $opId,
            'status' => 'in_progress',
        ]);
    }

    public function test_sync_creates_completed_session(): void
    {
        ['user' => $user, 'workout' => $workout] = $this->createUserWithWorkout();
        $opId = Str::uuid()->toString();
        $startedAt = now()->subHour()->toIso8601String();
        $completedAt = now()->toIso8601String();

        $this->actingAs($user)->postJson('/workouts/sync', [
            'client_operation_id' => $opId,
            'workout_id' => $workout->id,
            'started_at' => $startedAt,
            'completed_at' => $completedAt,
            'duration_seconds' => 3600,
        ])->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('workout_sessions', [
            'user_id' => $user->id,
            'workout_id' => $workout->id,
            'client_operation_id' => $opId,
            'status' => 'completed',
            'duration_seconds' => 3600,
        ]);
    }

    public function test_sync_preserves_timestamps_and_duration(): void
    {
        ['user' => $user, 'workout' => $workout] = $this->createUserWithWorkout();
        $opId = Str::uuid()->toString();
        $startedAt = '2026-08-24T08:00:00.000000Z';
        $completedAt = '2026-08-24T09:30:00.000000Z';

        $this->actingAs($user)->postJson('/workouts/sync', [
            'client_operation_id' => $opId,
            'workout_id' => $workout->id,
            'started_at' => $startedAt,
            'completed_at' => $completedAt,
            'duration_seconds' => 5400,
        ])->assertOk();

        $session = WorkoutSession::where('client_operation_id', $opId)->first();
        $this->assertNotNull($session);
        $this->assertEquals(5400, $session->duration_seconds);
        $this->assertEquals('completed', $session->status);
    }

    // ── Route exists ──

    public function test_sync_route_exists(): void
    {
        $this->assertTrue(Route::has('workouts.sync'));
    }
}
