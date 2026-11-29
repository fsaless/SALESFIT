<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use App\Models\WorkoutSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SyncController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'client_operation_id' => 'required|string|max:36',
            'workout_id'          => 'required|integer|exists:workouts,id',
            'started_at'          => 'required|date',
            'completed_at'        => 'nullable|date',
            'duration_seconds'    => 'nullable|integer|min:0',
        ]);

        $userId = Auth::id();
        $clientOpId = $validated['client_operation_id'];

        $workout = Workout::findOrFail($validated['workout_id']);

        $session = DB::transaction(function () use ($userId, $clientOpId, $validated, $workout) {
            $existing = WorkoutSession::where('client_operation_id', $clientOpId)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            $data = [
                'user_id'              => $userId,
                'workout_id'           => $workout->id,
                'client_operation_id'  => $clientOpId,
                'started_at'           => $validated['started_at'],
                'status'               => !empty($validated['completed_at']) ? 'completed' : 'in_progress',
            ];

            if (!empty($validated['completed_at'])) {
                $data['completed_at'] = $validated['completed_at'];
            }

            if (!empty($validated['duration_seconds'])) {
                $data['duration_seconds'] = $validated['duration_seconds'];
            }

            return WorkoutSession::create($data);
        });

        if ($session->user_id !== $userId) {
            return response()->json(['error' => 'Operação não autorizada.'], 403);
        }

        return response()->json([
            'ok'         => true,
            'session_id' => $session->id,
            'synced'     => true,
        ]);
    }
}
