<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use App\Models\WorkoutSession;
use App\Support\DurationHelper;
use App\Support\SessionStatsHelper;
use App\Support\WorkoutDayHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        $stats = SessionStatsHelper::weeklyStats($userId);
        $totalCompleted = $stats['totalCompleted'];
        $totalTimeSeconds = $stats['totalTimeSeconds'];
        $completedThisWeek = $stats['completedThisWeek'];
        $weekStart = $stats['weekStart'];

        $workouts = Cache::remember('workouts_by_day', now()->addHours(24), function () {
            return Workout::all()->keyBy('week_day');
        });

        $todayWorkout = $workouts->get(WorkoutDayHelper::currentWeekDay());

        $schedule = $this->buildWeeklySchedule($workouts);

        $performance = $this->buildWeeklyPerformance($userId, $weekStart);

        $inProgressSession = WorkoutSession::where('user_id', $userId)
            ->where('status', 'in_progress')
            ->with('workout:id,name,week_day')
            ->latest('started_at')
            ->first();

        $lastSessionData = SessionStatsHelper::lastSession($userId);

        $totalWorkoutsInPlan = $workouts->count();
        $weekWorkoutDays = $workouts->where('is_rest_day', false)->count();

        $progressData = $this->buildProgress($totalCompleted, $completedThisWeek, $weekWorkoutDays);
        $pct = max(0, min(100, (int) ($progressData['percent'] ?? 0)));
        $circ = 2 * pi() * 42;
        $dash = round($circ * (1 - $pct / 100), 2);

        return view('dashboard.index', [
            'greeting'         => $this->buildGreeting(),
            'workout'          => $this->buildTodayWorkout($todayWorkout),
            'progress'         => $progressData,
            'stats'            => $this->buildStats($totalCompleted, $completedThisWeek, $totalTimeSeconds, $weekWorkoutDays),
            'schedule'         => $schedule,
            'performance'      => $performance,
            'inProgressSession' => $inProgressSession,
            'lastSession'      => $lastSessionData,
            'pct'              => $pct,
            'circ'             => $circ,
            'dash'             => $dash,
        ]);
    }

    protected function buildGreeting(): array
    {
        $name = Auth::user()->name;
        $firstName = explode(' ', $name)[0];

        return [
            'title'   => "Olá, {$firstName}",
            'message' => 'Foco hoje, resultado sempre!',
            'period'  => $this->greetingPeriod(),
        ];
    }

    protected function buildTodayWorkout(?Workout $workout): array
    {
        if (! $workout || $workout->is_rest_day) {
            return [
                'week_day'     => WorkoutDayHelper::currentWeekDay(),
                'name'         => 'Descanso',
                'exercises'    => 0,
                'sets'         => 0,
                'duration_min' => 0,
                'intensity'    => '-',
                'image'        => null,
                'is_rest'      => true,
            ];
        }

        $exerciseCount = $workout->exercises->count();
        $totalSets = $workout->exercises->sum(fn ($e) => (int) ($e->pivot->sets ?? 0));

        return [
            'week_day'     => WorkoutDayHelper::currentWeekDay(),
            'name'         => $workout->name,
            'exercises'    => $exerciseCount,
            'sets'         => (int) $totalSets,
            'duration_min' => 0,
            'intensity'    => '-',
            'image'        => null,
            'is_rest'      => false,
            'workout_id'   => $workout->id,
        ];
    }

    protected function buildProgress(int $totalCompleted, int $completedThisWeek, int $weekWorkoutDays): array
    {
        $percent = $weekWorkoutDays > 0
            ? (int) round(($completedThisWeek / $weekWorkoutDays) * 100)
            : 0;

        $label = 'Progresso semanal';
        if ($completedThisWeek === 0) {
            $sublabel = 'Comece sua semana!';
        } elseif ($percent >= 100) {
            $sublabel = 'Semana completa!';
        } elseif ($percent >= 50) {
            $sublabel = 'Você está indo muito bem';
        } else {
            $sublabel = 'Continue firme';
        }

        return [
            'percent'   => min(100, $percent),
            'completed' => $completedThisWeek,
            'total'     => $weekWorkoutDays,
            'label'     => $label,
            'sublabel'  => $sublabel,
        ];
    }

    protected function buildStats(int $totalCompleted, int $completedThisWeek, int $totalTimeSeconds, int $weekWorkoutDays): array
    {
        $avgDuration = DurationHelper::format(SessionStatsHelper::averageDuration(Auth::id()));

        $totalFormatted = DurationHelper::format($totalTimeSeconds);

        return [
            [
                'value' => "{$completedThisWeek}/{$weekWorkoutDays}",
                'label' => 'Treinos concluídos',
                'hint'  => 'Esta semana',
            ],
            [
                'value' => (string) $totalCompleted,
                'label' => 'Total de treinos',
                'hint'  => 'Todos os tempos',
                'accent' => true,
            ],
            [
                'value' => $totalFormatted,
                'label' => 'Tempo total',
                'hint'  => 'Acumulado',
            ],
            [
                'value' => $avgDuration,
                'label' => 'Média por treino',
                'hint'  => 'Duração média',
            ],
        ];
    }

    protected function buildWeeklySchedule(\Illuminate\Support\Collection $workouts): array
    {
        $dayMap = [];
        foreach (WorkoutDayHelper::dayOrderMap() as $fullName => $iso) {
            $dayMap[$fullName] = ['short' => WorkoutDayHelper::shortDay($fullName), 'iso' => $iso];
        }

        $activeShort = WorkoutDayHelper::shortDay(WorkoutDayHelper::currentWeekDay());
        $schedule = [];

        foreach ($dayMap as $fullName => $info) {
            $workout = $workouts->get($fullName);
            $isRest = $workout ? $workout->is_rest_day : true;
            $name = $workout ? ($isRest ? 'Descanso' : $workout->name) : '—';

            $schedule[] = [
                'day'      => $fullName,
                'short'    => $info['short'],
                'workout'  => $name,
                'is_rest'  => $isRest,
                'is_today' => $info['short'] === $activeShort,
            ];
        }

        return $schedule;
    }

    protected function buildWeeklyPerformance(int $userId, Carbon $weekStart): array
    {
        $weekSessions = WorkoutSession::where('user_id', $userId)
            ->where('status', 'completed')
            ->whereBetween('completed_at', [$weekStart, (clone $weekStart)->endOfWeek(Carbon::SUNDAY)])
            ->get()
            ->groupBy(fn (WorkoutSession $s) => $s->completed_at->isoFormat('YYYY-MM-DD'));

        $activeShort = WorkoutDayHelper::shortDay(WorkoutDayHelper::currentWeekDay());
        $performance = [];
        $maxCount = 0;

        for ($i = 0; $i < 7; $i++) {
            $day = (clone $weekStart)->addDays($i);
            $key = $day->format('Y-m-d');
            $count = isset($weekSessions[$key]) ? $weekSessions[$key]->count() : 0;
            $dayShort = SessionStatsHelper::dayLabel($day->dayOfWeekIso);

            if ($count > $maxCount) $maxCount = $count;

            $performance[] = [
                'day'      => $dayShort,
                'value'    => $count,
                'is_rest'  => $day->dayOfWeekIso >= 6,
                'is_today' => $dayShort === $activeShort,
            ];
        }

        return [
            'days'    => $performance,
            'max'     => max(1, $maxCount),
        ];
    }

    protected function greetingPeriod(): string
    {
        $hour = (int) Carbon::now()->format('G');
        return match (true) {
            $hour < 12 => 'Bom dia',
            $hour < 18 => 'Boa tarde',
            default    => 'Boa noite',
        };
    }
}
