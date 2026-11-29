<?php

namespace App\Http\Controllers;

use App\Models\WorkoutSession;
use App\Support\DurationHelper;
use App\Support\SessionStatsHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProgressController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        $ws = SessionStatsHelper::weeklyStats($userId);
        $totalCompleted = $ws['totalCompleted'];
        $totalTimeSeconds = $ws['totalTimeSeconds'];
        $completedThisWeek = $ws['completedThisWeek'];
        $weekStart = $ws['weekStart'];
        $averageDurationSeconds = SessionStatsHelper::averageDuration($userId);

        $completed = SessionStatsHelper::completedBase($userId);

        $sevenDaysAgo = Carbon::now()->subDays(6)->startOfDay();
        $completedLast7Days = (clone $completed)
            ->where('completed_at', '>=', $sevenDaysAgo)
            ->count();

        $history = (clone $completed)
            ->with('workout:id,name,week_day')
            ->orderByDesc('completed_at')
            ->paginate(10);

        $history->getCollection()->transform(fn (WorkoutSession $s) => [
            'workout_name'  => $s->workout->name,
            'week_day'      => $s->workout->week_day,
            'date'          => $s->completed_at->format('Y-m-d'),
            'date_br'       => $s->completed_at->format('d/m/Y'),
            'started_at'    => $s->started_at->format('H:i'),
            'duration'      => DurationHelper::format($s->duration_seconds),
            'duration_sec'  => $s->duration_seconds,
            'status'        => $s->status,
        ]);

        $weeklyPerformance = SessionStatsHelper::weeklyPerformance($userId, $weekStart);
        $workoutBreakdown = SessionStatsHelper::workoutBreakdown($userId);

        return view('pages.progress', [
            'active'                   => 'progress',
            'totalCompleted'           => $totalCompleted,
            'totalTimeSeconds'         => $totalTimeSeconds,
            'totalTimeFormatted'       => DurationHelper::format($totalTimeSeconds),
            'averageDurationSeconds'   => $averageDurationSeconds,
            'averageDurationFormatted' => DurationHelper::format($averageDurationSeconds),
            'completedThisWeek'        => $completedThisWeek,
            'completedLast7Days'       => $completedLast7Days,
            'history'                  => $history,
            'weeklyPerformance'        => $weeklyPerformance,
            'workoutBreakdown'         => $workoutBreakdown,
        ]);
    }
}
