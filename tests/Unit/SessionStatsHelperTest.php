<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Workout;
use App\Models\WorkoutSession;
use App\Models\Exercise;
use App\Support\SessionStatsHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionStatsHelperTest extends TestCase
{
    use RefreshDatabase;

    public function test_weekly_stats_returns_correct_structure(): void
    {
        $user = User::factory()->create();

        $stats = SessionStatsHelper::weeklyStats($user->id);

        $this->assertArrayHasKey('totalCompleted', $stats);
        $this->assertArrayHasKey('totalTimeSeconds', $stats);
        $this->assertArrayHasKey('completedThisWeek', $stats);
        $this->assertArrayHasKey('weekStart', $stats);
        $this->assertArrayHasKey('weekEnd', $stats);
    }

    public function test_completed_base_returns_empty_when_no_sessions(): void
    {
        $user = User::factory()->create();

        $result = SessionStatsHelper::completedBase($user->id)->get();

        $this->assertTrue($result->isEmpty());
    }

    public function test_last_session_returns_null_when_no_sessions(): void
    {
        $user = User::factory()->create();

        $result = SessionStatsHelper::lastSession($user->id);

        $this->assertNull($result);
    }

    public function test_last_session_returns_formatted_data(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create(['name' => 'Treino A']);
        $workout->exercises()->attach(Exercise::factory()->count(3)->create());

        WorkoutSession::factory()->create([
            'user_id'         => $user->id,
            'workout_id'      => $workout->id,
            'status'          => 'completed',
            'completed_at'    => now(),
            'duration_seconds' => 3600,
        ]);

        $result = SessionStatsHelper::lastSession($user->id);

        $this->assertNotNull($result);
        $this->assertEquals('Treino A', $result['name']);
        $this->assertArrayHasKey('date_br', $result);
        $this->assertArrayHasKey('duration', $result);
    }

    public function test_day_label_returns_correct_labels(): void
    {
        $this->assertEquals('Seg', SessionStatsHelper::dayLabel(1));
        $this->assertEquals('Ter', SessionStatsHelper::dayLabel(2));
        $this->assertEquals('Qua', SessionStatsHelper::dayLabel(3));
        $this->assertEquals('Qui', SessionStatsHelper::dayLabel(4));
        $this->assertEquals('Sex', SessionStatsHelper::dayLabel(5));
        $this->assertEquals('Sáb', SessionStatsHelper::dayLabel(6));
        $this->assertEquals('Dom', SessionStatsHelper::dayLabel(7));
        $this->assertEquals('?', SessionStatsHelper::dayLabel(99));
    }

    public function test_average_duration_returns_zero_when_no_sessions(): void
    {
        $user = User::factory()->create();

        $result = SessionStatsHelper::averageDuration($user->id);

        $this->assertEquals(0, $result);
    }

    public function test_average_duration_returns_correct_value(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->create();
        $workout->exercises()->attach(Exercise::factory()->count(3)->create());

        WorkoutSession::factory()->create([
            'user_id'         => $user->id,
            'workout_id'      => $workout->id,
            'status'          => 'completed',
            'duration_seconds' => 3600,
        ]);

        WorkoutSession::factory()->create([
            'user_id'         => $user->id,
            'workout_id'      => $workout->id,
            'status'          => 'completed',
            'duration_seconds' => 1800,
        ]);

        $result = SessionStatsHelper::averageDuration($user->id);

        $this->assertEquals(2700, $result);
    }

    public function test_weekly_performance_returns_7_days(): void
    {
        $user = User::factory()->create();
        $weekStart = now()->startOfWeek();

        $result = SessionStatsHelper::weeklyPerformance($user->id, $weekStart);

        $this->assertCount(7, $result);
        $this->assertArrayHasKey('date', $result[0]);
        $this->assertArrayHasKey('day_short', $result[0]);
        $this->assertArrayHasKey('count', $result[0]);
    }
}
