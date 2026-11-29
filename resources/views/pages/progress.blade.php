@extends('layouts.app', ['active' => $active])

@section('title', 'Progresso — SALES FIT')

@section('content')
<div class="sf-container">

    {{-- Header --}}
    <section class="sf-greeting sf-rise">
        <h1 class="sf-greeting__title">PROGRESSO</h1>
        <p class="sf-greeting__sub">Acompanhe sua evolução nos treinos.</p>
    </section>

    {{-- Summary cards --}}
    <section class="sf-progress__summary sf-rise sf-rise-1">
        <div class="sf-progress__card">
            <span class="sf-progress__card-value">{{ $totalCompleted }}</span>
            <span class="sf-progress__card-label">TREINOS CONCLUÍDOS</span>
        </div>
        <div class="sf-progress__card">
            <span class="sf-progress__card-value">{{ $totalTimeFormatted }}</span>
            <span class="sf-progress__card-label">TEMPO TOTAL</span>
        </div>
        <div class="sf-progress__card">
            <span class="sf-progress__card-value">{{ $averageDurationFormatted }}</span>
            <span class="sf-progress__card-label">DURAÇÃO MÉDIA</span>
        </div>
        <div class="sf-progress__card sf-progress__card--accent">
            <span class="sf-progress__card-value">{{ $completedThisWeek }}</span>
            <span class="sf-progress__card-label">TREINOS ESTA SEMANA</span>
        </div>
    </section>

    {{-- Weekly performance --}}
    <section class="sf-section sf-rise sf-rise-2">
        <h2 class="sf-section__title">DESEMPENHO DA SEMANA</h2>
        <div class="sf-progress__week">
            @foreach($weeklyPerformance as $day)
                <div class="sf-progress__day {{ $day['has_workout'] ? 'sf-progress__day--active' : '' }}">
                    <span class="sf-progress__day-label">{{ $day['day_short'] }}</span>
                    <div class="sf-progress__day-dot-wrap">
                        @if($day['has_workout'])
                            <div class="sf-progress__day-dot sf-progress__day-dot--done">
                                @if($day['count'] > 1)
                                    <span class="sf-progress__day-count">{{ $day['count'] }}</span>
                                @endif
                            </div>
                        @else
                            <div class="sf-progress__day-dot"></div>
                        @endif
                    </div>
                    <span class="sf-progress__day-date">{{ $day['date_br'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- History --}}
    <section class="sf-section sf-rise sf-rise-3">
        <h2 class="sf-section__title">HISTÓRICO DE TREINOS</h2>
        @if($history->isEmpty())
            <div class="sf-progress__empty">
                <div class="sf-progress__empty-icon"><x-icon name="dumbbell" /></div>
                <p class="sf-progress__empty-title">Nenhum treino concluído ainda.</p>
                <p class="sf-progress__empty-sub">Inicie seu primeiro treino para começar a acompanhar seu progresso.</p>
                <a class="sf-progress__empty-link" href="{{ route('workouts') }}">Ir para treinos →</a>
            </div>
        @else
            <div class="sf-progress__history">
                @foreach($history as $item)
                    <div class="sf-progress__hist-item">
                        <div class="sf-progress__hist-main">
                            <span class="sf-progress__hist-name">{{ $item['workout_name'] }}</span>
                            <span class="sf-progress__hist-meta">{{ $item['date_br'] }} · {{ $item['started_at'] }}</span>
                        </div>
                        <span class="sf-progress__hist-duration">{{ $item['duration'] }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Workout breakdown --}}
    <section class="sf-section sf-rise sf-rise-4">
        <h2 class="sf-section__title">TREINOS MAIS REALIZADOS</h2>
        @if($workoutBreakdown->isEmpty())
            <div class="sf-progress__empty">
                <p class="sf-progress__empty-title">Nenhum dado disponível.</p>
            </div>
        @else
            @php $maxTotal = $workoutBreakdown->first()['total'] ?? 1; @endphp
            <div class="sf-progress__breakdown">
                @foreach($workoutBreakdown as $item)
                    @php $pct = round(($item['total'] / $maxTotal) * 100); @endphp
                    <div class="sf-progress__bd-row">
                        <div class="sf-progress__bd-info">
                            <span class="sf-progress__bd-name">{{ $item['name'] }}</span>
                            <span class="sf-progress__bd-count">{{ $item['total'] }} treino{{ $item['total'] > 1 ? 's' : '' }}</span>
                        </div>
                        <div class="sf-progress__bd-bar">
                            <div class="sf-progress__bd-fill" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

</div>
@endsection
