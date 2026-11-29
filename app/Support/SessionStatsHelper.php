<?php

namespace App\Support;

use App\Models\WorkoutSession;
use Carbon\Carbon;

class SessionStatsHelper
{
    /**
     * Base query for completed sessions of a user.
     */
    public static function completedBase(int $userId): \Illuminate\Database\Eloquent\Builder
    {
        return WorkoutSession::where('user_id', $userId)
            ->where('status', 'completed');
    }

    /**
     * Weekly stats: total completed, total time, completed this week.
     */
    public static function weeklyStats(int $userId): array
    {
        $now = Carbon::now();
        $weekStart = (clone $now)->startOfWeek(Carbon::MONDAY);
        $weekEnd = (clone $now)->endOfWeek(Carbon::SUNDAY);

        $base = static::completedBase($userId);

        $totals = (clone $base)
            ->selectRaw('COUNT(*) as total_completed, COALESCE(SUM(duration_seconds), 0) as total_time')
            ->first();

        $completedThisWeek = (clone $base)
            ->whereBetween('completed_at', [$weekStart, $weekEnd])
            ->count();

        return [
            'totalCompleted'    => (int) $totals->total_completed,
            'totalTimeSeconds'  => (int) $totals->total_time,
            'completedThisWeek' => $completedThisWeek,
            'weekStart'         => $weekStart,
            'weekEnd'           => $weekEnd,
        ];
    }

    /**
     * Last completed session formatted for display.
     */
    public static function lastSession(int $userId): ?array
    {
        $session = static::completedBase($userId)
            ->with('workout:id,name')
            ->latest('completed_at')
            ->first();

        if (! $session) {
            return null;
        }

        return [
            'workout_id' => $session->workout_id,
            'name'       => $session->workout->name,
            'date_br'    => $session->completed_at->format('d/m/Y'),
            'time'       => $session->completed_at->format('H:i'),
            'duration'   => DurationHelper::format($session->duration_seconds),
        ];
    }

    /**
     * ISO day-of-week → short label (1=Mon..7=Sun).
     */
    public static function dayLabel(int $iso): string
    {
        return match ($iso) {
            1 => 'Seg', 2 => 'Ter', 3 => 'Qua',
            4 => 'Qui', 5 => 'Sex', 6 => 'Sáb', 7 => 'Dom',
            default => '?',
        };
    }

    /**
     * Average duration in seconds across all completed sessions.
     */
    public static function averageDuration(int $userId): int
    {
        $stats = (static::completedBase($userId))
            ->selectRaw('COUNT(*) as total_completed, COALESCE(SUM(duration_seconds), 0) as total_time')
            ->first();

        return $stats->total_completed > 0
            ? (int) round($stats->total_time / $stats->total_completed)
            : 0;
    }

    /**
     * Weekly performance data for chart display.
     */
    public static function weeklyPerformance(int $userId, Carbon $weekStart): array
    {
        $weekEnd = (clone $weekStart)->endOfWeek(Carbon::SUNDAY);

        $weekSessions = (static::completedBase($userId))
            ->whereBetween('completed_at', [$weekStart, $weekEnd])
            ->get()
            ->groupBy(fn (WorkoutSession $s) => $s->completed_at->isoFormat('YYYY-MM-DD'));

        $performance = [];
        for ($i = 0; $i < 7; $i++) {
            $day = (clone $weekStart)->addDays($i);
            $key = $day->format('Y-m-d');
            $count = isset($weekSessions[$key]) ? $weekSessions[$key]->count() : 0;

            $performance[] = [
                'date'       => $key,
                'date_br'    => $day->format('d/m'),
                'day_short'  => static::dayLabel($day->dayOfWeekIso),
                'count'      => $count,
                'has_workout' => $count > 0,
            ];
        }

        return $performance;
    }

    /**
     * Workout breakdown by name with completion counts.
     */
    public static function workoutBreakdown(int $userId): \Illuminate\Support\Collection
    {
        return (static::completedBase($userId))
            ->join('workouts', 'workouts.id', '=', 'workout_sessions.workout_id')
            ->select('workouts.name', \Illuminate\Support\Facades\DB::raw('COUNT(*) as total'))
            ->groupBy('workouts.name')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'name'  => $row->name,
                'total' => (int) $row->total,
            ]);
    }
}
