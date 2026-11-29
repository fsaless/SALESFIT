<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use App\Models\WorkoutSession;
use App\Support\WorkoutDayHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WorkoutController extends Controller
{
    public function index(): View
    {
        $dayOrder = WorkoutDayHelper::dayOrderMap();

        $workouts = Workout::query()
            ->withCount('exercises')
            ->get()
            ->sortBy(fn (Workout $w) => $dayOrder[$w->week_day] ?? 99)
            ->values();

        return view('workouts.index', [
            'active'   => 'workouts',
            'workouts' => $workouts,
            'today'    => WorkoutDayHelper::currentWeekDay(),
        ]);
    }

    public function show(Workout $workout): View
    {
        $workout->load('exercises');

        return view('workouts.show', [
            'active'        => 'workouts',
            'workout'       => $workout,
            'exerciseCount' => $workout->exercises->count(),
            'totalSets'     => $workout->exercises->sum(fn ($e) => (int) ($e->pivot->sets ?? 0)),
        ]);
    }

    public function start(Workout $workout): View|RedirectResponse
    {
        $workout->load('exercises');

        if ($workout->is_rest_day || $workout->exercises->isEmpty()) {
            return redirect()->route('workouts.show', $workout);
        }

        $userId = Auth::id();

        $session = WorkoutSession::findOrCreateInProgress($workout, $userId);

        // Pre-resolve image paths in controller instead of Blade
        $exercisesData = $workout->exercises->map(function ($ex) {
            return [
                'id'            => $ex->id,
                'name'          => $ex->name,
                'muscle_group'  => $ex->muscle_group,
                'description'   => $ex->description,
                'sets'          => (int) $ex->pivot->sets,
                'reps'          => $ex->pivot->reps,
                'rest_seconds'  => (int) $ex->pivot->rest_seconds,
                'image_start'   => $ex->image_start && file_exists(public_path($ex->image_start)) ? asset($ex->image_start) : null,
                'image_peak'    => $ex->image_peak && file_exists(public_path($ex->image_peak)) ? asset($ex->image_peak) : null,
            ];
        })->toArray();

        $totalExercises = count($exercisesData);
        $firstExercise = $workout->exercises->first();

        $workoutData = [
            'id'           => $workout->id,
            'name'         => $workout->name,
            'week_day'     => $workout->week_day,
            'show_url'     => route('workouts.show', $workout),
            'session_id'   => $session->id,
            'complete_url' => route('workouts.complete', [$workout, $session]),
        ];

        return view('workouts.start', [
            'active'         => 'workouts',
            'workout'        => $workout,
            'session'        => $session,
            'exercisesData'  => $exercisesData,
            'workoutData'    => $workoutData,
            'totalExercises' => $totalExercises,
            'firstExercise'  => $firstExercise,
        ]);
    }

    public function complete(Workout $workout, WorkoutSession $session): JsonResponse
    {
        $userId = Auth::id();

        if ($session->user_id !== $userId) {
            return response()->json(['error' => 'Sessão não encontrada.'], 404);
        }

        if ($session->workout_id !== $workout->id) {
            return response()->json(['error' => 'Sessão não pertence a este treino.'], 403);
        }

        if ($session->status !== 'in_progress') {
            return response()->json(['error' => 'Sessão já finalizada.'], 422);
        }

        $session->completeSession();

        return response()->json([
            'ok'               => true,
            'duration_seconds' => $session->duration_seconds,
        ]);
    }
}
