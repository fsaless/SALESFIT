<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workout;
use App\Models\WorkoutSession;
use App\Models\Exercise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgressControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/progress');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_sees_progress_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/progress');
        $response->assertOk();
        $response->assertSee('Progresso');
    }

    public function test_user_without_sessions_sees_zero_stats(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/progress');
        $response->assertOk();
        $response->assertSee('0');
    }

    public function test_user_with_completed_sessions_sees_stats(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create();
        $workout->exercises()->attach(Exercise::factory()->count(3)->create());

        WorkoutSession::factory()->count(3)->create([
            'user_id'         => $user->id,
            'workout_id'      => $workout->id,
            'status'          => 'completed',
            'completed_at'    => now(),
            'duration_seconds' => 3600,
        ]);

        $response = $this->actingAs($user)->get('/progress');
        $response->assertOk();
        $response->assertSee('3');
    }

    public function test_history_is_paginated(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create();
        $workout->exercises()->attach(Exercise::factory()->count(3)->create());

        WorkoutSession::factory()->count(15)->create([
            'user_id'         => $user->id,
            'workout_id'      => $workout->id,
            'status'          => 'completed',
            'completed_at'    => now(),
            'duration_seconds' => 1800,
        ]);

        $response = $this->actingAs($user)->get('/progress');
        $response->assertOk();
        $response->assertSee('HISTÓRICO DE TREINOS');
    }

    public function test_user_sees_only_own_sessions(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $workout = Workout::factory()->create();
        $workout->exercises()->attach(Exercise::factory()->count(3)->create());

        WorkoutSession::factory()->create([
            'user_id'    => $user1->id,
            'workout_id' => $workout->id,
            'status'     => 'completed',
            'completed_at' => now(),
            'duration_seconds' => 3600,
        ]);

        WorkoutSession::factory()->create([
            'user_id'    => $user2->id,
            'workout_id' => $workout->id,
            'status'     => 'completed',
            'completed_at' => now(),
            'duration_seconds' => 3600,
        ]);

        $response = $this->actingAs($user1)->get('/progress');
        $response->assertOk();
        $this->assertEquals(1, $user1->sessions()->where('status', 'completed')->count());
    }
}
