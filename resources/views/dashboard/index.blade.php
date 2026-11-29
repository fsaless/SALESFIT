@extends('layouts.app', ['active' => 'dashboard'])

@php
    /** @var array $greeting */
    /** @var array $workout */
    /** @var array $progress */
    /** @var array $stats */
    /** @var array $schedule */
    /** @var array $performance — ['days' => [...], 'max' => int] */
    /** @var \App\Models\WorkoutSession|null $inProgressSession */
    /** @var array|null $lastSession */

    $perfDays   = $performance['days'] ?? [];
    $perfMax    = max(1, (int) ($performance['max'] ?? 1));
@endphp

@section('title', 'SALES FIT — Início')

@section('content')
<div class="sf-container">

    {{-- ═══ GREETING ═══ --}}
    <section class="sf-greeting sf-rise">
        <h1 class="sf-greeting__title">{{ $greeting['title'] }} <em></em></h1>
        <p class="sf-greeting__sub">{{ $greeting['message'] }}</p>
    </section>

    {{-- ═══ IN-PROGRESS SESSION BANNER ═══ --}}
    @if($inProgressSession)
        <section class="sf-rise sf-rise-1" aria-label="Treino em andamento">
            <a href="{{ route('workouts.start', $inProgressSession->workout_id) }}" class="sf-dash-banner">
                <div class="sf-dash-banner__icon">
                    <x-icon name="play" />
                </div>
                <div class="sf-dash-banner__body">
                    <div class="sf-dash-banner__title">Treino em andamento</div>
                    <div class="sf-dash-banner__sub">
                        {{ $inProgressSession->workout->name }} · Iniciado às {{ $inProgressSession->started_at->format('H:i') }}
                    </div>
                </div>
                <span class="sf-dash-banner__cta">Continuar →</span>
            </a>
        </section>
    @endif

    {{-- ═══ TODAY'S WORKOUT ═══ --}}
    <section class="sf-rise sf-rise-1" aria-label="Treino de hoje">
        @if($workout['is_rest'] ?? false)
            <div class="sf-dash-rest">
                <div class="sf-dash-rest__day">{{ $workout['week_day'] }}</div>
                <div class="sf-dash-rest__icon">
                    <x-icon name="dumbbell" />
                </div>
                <div class="sf-dash-rest__title">Dia de descanso</div>
                <div class="sf-dash-rest__text">Recupere-se hoje e volte mais forte amanhã.</div>
            </div>
        @else
            <x-workout-card :workout="$workout" />
        @endif
    </section>

    {{-- ═══ PROGRESS + STATS ═══ --}}
    <section class="sf-section" aria-label="Seu progresso">
        <div class="sf-section__head sf-rise sf-rise-2">
            <h2 class="sf-section__title">Seu progresso</h2>
        </div>

        <div class="sf-grid">
            {{-- Progress ring --}}
            <div class="sf-stat sf-stat--wide sf-progress-card sf-rise sf-rise-2">
                <div class="sf-ring" role="img" aria-label="{{ $pct }}% de progresso semanal">
                    <svg viewBox="0 0 96 96" width="100%" height="100%">
                        <circle class="sf-ring__track" cx="48" cy="48" r="42" fill="none" stroke-width="8"/>
                        <circle class="sf-ring__value"
                                cx="48" cy="48" r="42" fill="none" stroke-width="8"
                                stroke-dasharray="{{ round($circ, 2) }}"
                                stroke-dashoffset="{{ $dash }}"/>
                    </svg>
                    <div class="sf-ring__text">
                        <span>{{ $pct }}%</span>
                        <small>semana</small>
                    </div>
                </div>
                <div class="sf-progress-card__body">
                    <div class="sf-progress-card__title">{{ $progress['label'] }}</div>
                    <div class="sf-progress-card__sub">
                        {{ $progress['completed'] }}/{{ $progress['total'] }} treinos · {{ $progress['sublabel'] }}
                    </div>
                </div>
            </div>

            @foreach($stats as $i => $stat)
                <x-dynamic-component
                    component="stat-card"
                    :value="$stat['value']"
                    :label="$stat['label']"
                    :hint="($stat['hint'] ?? null)"
                    :accent="($stat['accent'] ?? false)"
                    class="sf-rise sf-rise-{{ min($i + 3, 6) }}"
                />
            @endforeach
        </div>
    </section>

    {{-- ═══ LAST SESSION ═══ --}}
    @if($lastSession)
        <section class="sf-section sf-rise sf-rise-3" aria-label="Último treino">
            <div class="sf-section__head">
                <h2 class="sf-section__title">Último treino</h2>
            </div>
            <a href="{{ route('workouts.show', $lastSession['workout_id']) }}" class="sf-dash-last">
                <div class="sf-dash-last__main">
                    <span class="sf-dash-last__name">{{ $lastSession['name'] }}</span>
                    <span class="sf-dash-last__meta">{{ $lastSession['date_br'] }} · {{ $lastSession['time'] }}</span>
                </div>
                <span class="sf-dash-last__duration">{{ $lastSession['duration'] }}</span>
            </a>
        </section>
    @endif

    {{-- ═══ WEEKLY SCHEDULE ═══ --}}
    <section class="sf-section" aria-label="Próximos treinos">
        <div class="sf-section__head sf-rise sf-rise-3">
            <h2 class="sf-section__title">Próximos treinos</h2>
            <a class="sf-section__link" href="{{ route('workouts') }}">Ver tudo</a>
        </div>

        <div class="sf-days sf-rise sf-rise-3" role="list">
            @foreach($schedule as $day)
                <x-day-card
                    :day="$day['day']"
                    :short="$day['short']"
                    :workout="$day['workout']"
                    :is_rest="$day['is_rest']"
                    :is_today="$day['is_today']"
                />
            @endforeach
        </div>
    </section>

    {{-- ═══ WEEKLY PERFORMANCE ═══ --}}
    <section class="sf-section" aria-label="Desempenho da semana">
        <div class="sf-section__head sf-rise sf-rise-4">
            <h2 class="sf-section__title">Desempenho da semana</h2>
        </div>

        <div class="sf-bars sf-rise sf-rise-4">
            @foreach($perfDays as $bar)
                @php
                    $cls = 'sf-bar';
                    $cls .= $bar['is_today'] ? ' sf-bar--today' : '';
                    $cls .= $bar['is_rest']   ? ' sf-bar--off'  : '';
                    $barPct = $bar['is_rest'] ? 0 : (int) round(($bar['value'] / $perfMax) * 100);
                @endphp
                <div class="{{ $cls }}">
                    <div class="sf-bar__track">
                        <div class="sf-bar__fill" data-bar-target="{{ $barPct }}"
                             style="height:0%"></div>
                        <div class="sf-bar__value">
                            {{ $bar['is_rest'] ? '–' : $bar['value'] }}
                        </div>
                    </div>
                    <div class="sf-bar__day">{{ $bar['day'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

</div>
@endsection
