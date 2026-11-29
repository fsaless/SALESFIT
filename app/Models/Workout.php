<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Workout extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'week_day',
        'description',
        'is_rest_day',
    ];

    protected $casts = [
        'is_rest_day' => 'boolean',
    ];

    /**
     * Exercícios deste treino, preservando a ordem definida na tabela
     * intermediária e carregando os valores específicos do pivot.
     */
    public function exercises(): BelongsToMany
    {
        return $this->belongsToMany(Exercise::class, 'workout_exercise')
            ->withPivot('position', 'sets', 'reps', 'rest_seconds')
            ->withTimestamps()
            ->orderByPivot('position');
    }

    /**
     * Registros da tabela intermediária, permitindo acessar os valores
     * específicos do exercício dentro deste treino diretamente.
     */
    public function workoutExercises(): HasMany
    {
        return $this->hasMany(WorkoutExercise::class);
    }

    /**
     * Sessões realizadas deste treino.
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(WorkoutSession::class);
    }
}