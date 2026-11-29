<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'muscle_group',
        'description',
        'sets',
        'reps',
        'rest_seconds',
        'image',
        'image_start',
        'image_peak',
    ];

    protected $casts = [
        'sets' => 'integer',
        'rest_seconds' => 'integer',
    ];

    /**
     * Treinos que contêm este exercício, preservando a ordem definida na
     * tabela intermediária e carregando os valores específicos do pivot.
     */
    public function workouts(): BelongsToMany
    {
        return $this->belongsToMany(Workout::class, 'workout_exercise')
            ->withPivot('position', 'sets', 'reps', 'rest_seconds')
            ->orderByPivot('position');
    }
}