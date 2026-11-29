@extends('layouts.app', ['active' => 'workouts'])

@section('title', 'Treinos — SALES FIT')

@section('content')
<div class="sf-container">
    {{-- Greeting --}}
    <section class="sf-greeting sf-rise">
        <h1 class="sf-greeting__title">Meus treinos</h1>
        <p class="sf-greeting__sub">Sua divisão semanal, direto do banco de dados.</p>
    </section>

    {{-- Weekly schedule --}}
    <section class="sf-section" aria-label="Divisão semanal de treinos">
        <div class="sf-section__head sf-rise sf-rise-1">
            <h2 class="sf-section__title">Divisão semanal</h2>
            <span class="sf-wlist__count">{{ $workouts->count() }} dias</span>
        </div>

        <div class="sf-wgrid">
            @foreach($workouts as $i => $workout)
                @php
                    $isToday = $workout->week_day === $today;
                    $rest    = (bool) $workout->is_rest_day;
                    $rise    = 'sf-rise sf-rise-' . (($i % 6) + 1);
                @endphp

                @if($rest)
                    <div class="sf-wcard sf-wcard--rest {{ $isToday ? 'sf-wcard--today' : '' }} {{ $rise }}"
                         role="listitem" aria-label="{{ $workout->week_day }} — descanso">
                        <div class="sf-wcard__top">
                            <span class="sf-wcard__day">{{ $workout->week_day }}</span>
                            @if($isToday)<span class="sf-wcard__tag">Hoje</span>@endif
                        </div>

                        <div class="sf-wcard__rest">
                            <span class="sf-wcard__rest-badge">Descanso</span>
                        </div>

                        <div class="sf-wcard__foot">
                            <span class="sf-wcard__cta">
                                <x-icon name="spark" />
                                Recuperação ativa
                            </span>
                        </div>
                    </div>
                @else
                    <a class="sf-wcard {{ $isToday ? 'sf-wcard--today' : '' }} {{ $rise }}"
                       href="{{ route('workouts.show', $workout) }}"
                       aria-label="{{ $workout->week_day }} — {{ $workout->name }}">
                        <div class="sf-wcard__top">
                            <span class="sf-wcard__day">{{ $workout->week_day }}</span>
                            @if($isToday)<span class="sf-wcard__tag">Hoje</span>@endif
                        </div>

                        <div class="sf-wcard__name">{{ $workout->name }}</div>

                        <div class="sf-wcard__meta">
                            <x-icon name="dumbbell" />
                            {{ $workout->exercises_count }}
                            {{ $workout->exercises_count === 1 ? 'exercício' : 'exercícios' }}
                        </div>

                        <div class="sf-wcard__foot">
                            <span class="sf-wcard__cta">
                                Ver treino
                                <x-icon name="arrow" />
                            </span>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>
    </section>
</div>
@endsection