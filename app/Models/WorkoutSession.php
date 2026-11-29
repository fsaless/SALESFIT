<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class WorkoutSession extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'workout_id',
        'client_operation_id',
        'started_at',
        'completed_at',
        'duration_seconds',
        'status',
    ];

    protected $casts = [
        'started_at'       => 'datetime',
        'completed_at'     => 'datetime',
        'duration_seconds' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workout(): BelongsTo
    {
        return $this->belongsTo(Workout::class);
    }

    /**
     * Mark this session as completed with duration.
     */
    public function completeSession(): bool
    {
        if ($this->status !== 'in_progress') {
            return false;
        }

        $now = now();

        return $this->update([
            'completed_at'     => $now,
            'duration_seconds' => (int) $this->started_at->diffInSeconds($now),
            'status'           => 'completed',
        ]);
    }

    /**
     * Find an existing in-progress session or create a new one.
     * Sessions older than 2 hours are considered expired and removed.
     */
    public static function findOrCreateInProgress(Workout $workout, int $userId): self
    {
        return DB::transaction(function () use ($workout, $userId) {
            $session = $workout->sessions()
                ->where('user_id', $userId)
                ->where('status', 'in_progress')
                ->latest('started_at')
                ->lockForUpdate()
                ->first();

            if ($session) {
                if ($session->started_at->lt(now()->subHours(2))) {
                    $session->delete();
                    $session = null;
                } else {
                    return $session;
                }
            }

            return $workout->sessions()->create([
                'user_id'    => $userId,
                'started_at' => now(),
                'status'     => 'in_progress',
            ]);
        });
    }
}
