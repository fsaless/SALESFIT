@php
    /**
     * @var string $day         e.g. "Segunda-feira"
     * @var string $short       e.g. "Seg"
     * @var string $workout
     * @var bool   $is_rest
     * @var bool   $is_today
     */
    $day      = $day ?? '—';
    $short    = $short ?? substr($day, 0, 3);
    $workout  = $workout ?? '';
    $is_rest  = $is_rest ?? false;
    $is_today = $is_today ?? false;

    $classes = 'sf-day';
    if ($is_today) $classes .= ' sf-day--active';
    if ($is_rest)  $classes .= ' sf-day--rest';
@endphp

<article class="{{ $classes }}">
    <div class="sf-day__name">{{ $day }}</div>
    <div class="sf-day__workout">{{ $workout }}</div>
    <span class="sf-day__pill">
        @if($is_rest) Descanso @elseif($is_today) Hoje @else Treino @endif
    </span>
</article>
