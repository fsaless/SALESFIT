@extends('layouts.app', ['active' => 'workouts'])

@section('title', $workout->name . ' — SALES FIT')

@section('content')
<div class="sf-container">

    {{-- Workout hero --}}
    <section class="sf-whero sf-rise" aria-label="Treino {{ $workout->name }}">
        <div class="sf-whero__body">
            <div class="sf-whero__day">{{ $workout->week_day }}</div>

            @if($workout->is_rest_day)
                <h1 class="sf-whero__name sf-whero__name--rest">Dia de descanso</h1>
                <p class="sf-whero__sub">Hora de recuperar o corpo e voltar com tudo amanhã.</p>
            @else
                <h1 class="sf-whero__name">{{ $workout->name }}</h1>

                <ul class="sf-whero__meta">
                    <li>
                        <b>{{ $exerciseCount }}</b>
                        {{ $exerciseCount === 1 ? 'exercício' : 'exercícios' }}
                    </li>
                    <li>
                        <b>{{ $totalSets }}</b>
                        {{ $totalSets === 1 ? 'série' : 'séries' }}
                    </li>
                </ul>
            @endif
        </div>
    </section>

    {{-- Start workout button --}}
    @if(!$workout->is_rest_day && $exerciseCount > 0)
        <div class="sf-wback sf-rise sf-rise-1">
            <a class="sf-btn sf-btn--primary" href="{{ route('workouts.start', $workout) }}">
                <x-icon name="dumbbell" />
                Começar treino
            </a>
        </div>
    @endif

    {{-- Exercises --}}
    @if(!$workout->is_rest_day)
        <section class="sf-section" aria-label="Exercícios do treino">
            <div class="sf-section__head sf-rise sf-rise-1">
                <h2 class="sf-section__title">Exercícios</h2>
            </div>

            <div class="sf-exgrid">
                @foreach($workout->exercises as $i => $exercise)
                    <article class="sf-excard sf-rise sf-rise-{{ ($i % 6) + 1 }}">
                        <div class="sf-excard__media">
                            @if($exercise->image && file_exists(public_path($exercise->image)))
                                <img src="{{ asset($exercise->image) }}"
                                     alt="{{ $exercise->name }}"
                                     loading="lazy">
                            @else
                                <span class="sf-excard__placeholder" aria-hidden="true">
                                    <x-icon name="dumbbell" />
                                </span>
                            @endif
                        </div>

                        <div class="sf-excard__body">
                            <span class="sf-excard__group">{{ $exercise->muscle_group }}</span>
                            <h3 class="sf-excard__name">{{ $exercise->name }}</h3>

                            <ul class="sf-excard__meta">
                                <li><b>{{ $exercise->pivot->sets }}</b> séries</li>
                                <li><b>{{ $exercise->pivot->reps }}</b> repetições</li>
                                <li>Descanso <b>{{ $exercise->pivot->rest_seconds }}s</b></li>
                            </ul>

                            <a class="sf-excard__cta"
                               href="{{ route('exercises.show', [$workout, $exercise]) }}"
                               aria-label="Ver exercício {{ $exercise->name }}">
                                Ver exercício
                                <x-icon name="arrow" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Back to workouts --}}
    <div class="sf-wback sf-rise sf-rise-6">
        <a class="sf-btn sf-btn--ghost" href="{{ route('workouts') }}">
            <x-icon name="arrow" />
            Voltar aos treinos
        </a>
    </div>
</div>
@endsection