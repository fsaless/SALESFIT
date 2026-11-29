@extends('layouts.app', ['active' => 'workouts'])

@section('app-mode', 'sf-app--workout-mode')

@section('title', 'Treino: ' . $workout->name . ' — SALES FIT')

@section('content')
<div class="sf-start" id="sf-start"
     data-workout='@json($workoutData)'
     data-exercises='@json($exercisesData)'>

    {{-- Top bar --}}
    <header class="sf-start__top">
        <a class="sf-start__back" href="{{ $workoutData['show_url'] }}"
           aria-label="Voltar ao treino {{ $workout->name }}">
            <x-icon name="arrow" />
            <span>Finalizar</span>
        </a>
        <div class="sf-start__info">
            <span class="sf-start__workout-name" id="sf-start-workout-name">{{ $workout->name }}</span>
            <span class="sf-start__day" id="sf-start-day">{{ $workout->week_day }}</span>
        </div>
    </header>

    {{-- Progress --}}
    <div class="sf-start__progress">
        <div class="sf-start__progress-bar" role="progressbar" aria-valuenow="{{ (1 / $totalExercises) * 100 }}" aria-valuemin="0" aria-valuemax="100">
            <div class="sf-start__progress-fill" id="sf-progress-fill" style="width: {{ (1 / $totalExercises) * 100 }}%"></div>
        </div>
        <span class="sf-start__progress-text" id="sf-progress-text">EXERCÍCIO 1 DE {{ $totalExercises }}</span>
    </div>

    {{-- Screen reader announcer --}}
    <div id="sf-sr-announce" class="sr-only" aria-live="polite"></div>

    {{-- Exercise card --}}
    <div class="sf-start__exercise" id="sf-exercise" tabindex="-1" aria-live="polite">

        {{-- Exercise header --}}
        <div class="sf-start__ex-header">
            <span class="sf-start__group" id="sf-group">{{ $firstExercise->muscle_group }}</span>
            <h1 class="sf-start__name" id="sf-name">{{ $firstExercise->name }}</h1>
        </div>

        {{-- Images: INÍCIO / PICO --}}
        <div class="sf-start__images" id="sf-images">
            <div class="sf-start__img-col">
                <span class="sf-start__img-label">INÍCIO</span>
                <div id="sf-img-start">
                    @if($exercisesData[0]['image_start'])
                        <img src="{{ $exercisesData[0]['image_start'] }}"
                             alt="{{ $firstExercise->name }} — início" loading="lazy">
                    @else
                        <div class="sf-start__img-placeholder">
                            <x-icon name="dumbbell" />
                            <span>Imagem em breve</span>
                        </div>
                    @endif
                </div>
            </div>
            <div class="sf-start__img-col">
                <span class="sf-start__img-label">PICO</span>
                <div id="sf-img-peak">
                    @if($exercisesData[0]['image_peak'])
                        <img src="{{ $exercisesData[0]['image_peak'] }}"
                             alt="{{ $firstExercise->name }} — pico" loading="lazy">
                    @else
                        <div class="sf-start__img-placeholder">
                            <x-icon name="dumbbell" />
                            <span>Imagem em breve</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Stats from pivot --}}
        <div class="sf-start__stats" id="sf-stats">
            <div class="sf-start__stat sf-start__stat--accent">
                <span class="sf-start__stat-value" id="sf-stat-sets">{{ $firstExercise->pivot->sets }}</span>
                <span class="sf-start__stat-label">SÉRIES</span>
            </div>
            <div class="sf-start__stat">
                <span class="sf-start__stat-value" id="sf-stat-reps">{{ $firstExercise->pivot->reps }}</span>
                <span class="sf-start__stat-label">REPETIÇÕES</span>
            </div>
            <div class="sf-start__stat">
                <span class="sf-start__stat-value" id="sf-stat-rest">{{ $firstExercise->pivot->rest_seconds }}s</span>
                <span class="sf-start__stat-label">DESCANSO</span>
            </div>
        </div>

        {{-- Series indicators --}}
        <div class="sf-start__series" id="sf-series">
            @for($s = 1; $s <= $firstExercise->pivot->sets; $s++)
                <div class="sf-start__serie" data-serie="{{ $s }}">
                    <span class="sf-start__serie-num">{{ $s }}</span>
                    <span class="sf-start__serie-label">SÉRIE {{ $s }}</span>
                </div>
            @endfor
        </div>

        {{-- Rest timer (hidden by default) --}}
        <div class="sf-start__rest" id="sf-rest" role="timer" aria-label="Timer de descanso" style="display:none;">
            <div class="sf-start__rest-status" id="sf-rest-status">DESCANSO</div>
            <div class="sf-start__rest-timer" id="sf-rest-timer">00:00</div>
            <div class="sf-start__rest-controls">
                <button class="sf-start__rest-btn" id="sf-rest-pause" type="button">PAUSAR</button>
                <button class="sf-start__rest-btn sf-start__rest-btn--skip" id="sf-rest-skip" type="button">PULAR DESCANSO</button>
            </div>
        </div>

        {{-- Como executar --}}
        <div class="sf-start__desc" id="sf-desc">
            <h3 class="sf-start__desc-title">COMO EXECUTAR</h3>
            <p class="sf-start__desc-text" id="sf-desc-text">{{ $firstExercise->description }}</p>
        </div>

    </div>

    {{-- Action button --}}
    <div class="sf-start__action" id="sf-action">
        <button class="sf-start__btn" type="button" id="sf-btn">
            <x-icon name="dumbbell" />
            <span id="sf-btn-text">INICIAR SÉRIE</span>
        </button>
    </div>

</div>
@endsection
