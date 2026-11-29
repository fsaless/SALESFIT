@props([
    'workout' => null,    // [week_day, name, exercises, sets, duration_min, intensity, image, workout_id]
])

@php
    $workout ??= null;
    if (!is_array($workout)) {
        $workout = [
            'week_day'     => 'Segunda-feira',
            'name'         => 'Treino',
            'exercises'    => 0,
            'sets'         => 0,
            'duration_min' => 0,
            'intensity'    => '-',
            'image'        => null,
            'workout_id'   => null,
        ];
    }
    $hasImage = !empty($workout['image']) && file_exists(public_path($workout['image']));
    $img      = $hasImage ? asset($workout['image']) : asset('images/exercise-placeholder.svg');
    $ctaUrl   = !empty($workout['workout_id']) ? route('workouts.start', $workout['workout_id']) : '#';
@endphp

<section class="sf-workout" aria-label="Treino de hoje">
    @if($hasImage)
        <img class="sf-workout__img" src="{{ $img }}" alt="{{ $workout['name'] }}" loading="lazy">
    @else
        <img class="sf-workout__img" src="{{ $img }}" alt="" aria-hidden="true" loading="lazy">
    @endif

    <div class="sf-workout__body">
        <span class="sf-workout__day">{{ $workout['week_day'] }}</span>
        <h2 class="sf-workout__name">{{ $workout['name'] }}</h2>

        <ul class="sf-workout__meta">
            <li><b>{{ $workout['exercises'] }}</b> exercícios</li>
            <li><b>{{ $workout['sets'] }}</b> séries</li>
            @if(!empty($workout['duration_min']))
                <li><b>{{ $workout['duration_min'] }}min</b></li>
            @endif
        </ul>

        <div class="sf-workout__cta">
            <a class="sf-btn sf-btn--primary" href="{{ $ctaUrl }}" data-workout-cta role="button" aria-label="Começar treino">
                <x-icon name="play" />
                <span>Começar treino</span>
            </a>
        </div>
    </div>
</section>
