<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutExercise extends Model
{
    use HasFactory;

    protected $table = 'workout_exercise';

    protected $fillable = [
        'workout_id',
        'exercise_id',
        'position',
        'sets',
        'reps',
        'rest_seconds',
    ];

    protected $casts = [
        'position' => 'integer',
        'sets' => 'integer',
        'rest_seconds' => 'integer',
    ];

    public function workout(): BelongsTo
    {
        return $this->belongsTo(Workout::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}