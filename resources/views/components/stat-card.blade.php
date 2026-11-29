@php
    /**
     * @var string  $value
     * @var string  $label
     * @var string  $hint
     * @var bool    $accent
     * @var string  $icon
     */
    $value  = $value ?? '';
    $label  = $label ?? '';
    $hint   = $hint ?? '';
    $accent = ($accent ?? false);
    $icon   = $icon ?? null;
    $extra  = $extra ?? null;
@endphp

<div class="sf-stat {{ $accent ? 'sf-stat--accent' : '' }} {{ $attributes->get('class', '') }}">
    @if($icon)
        <div style="color: {{ $accent ? 'var(--sf-orange)' : 'var(--sf-text-faint)' }}; margin-bottom:8px;">
            <x-icon name="{{ $icon }}" />
        </div>
    @endif

    <div class="sf-stat__value">{{ $value }}</div>
    <div class="sf-stat__label">{{ $label }}</div>
    @if($hint)
        <div class="sf-stat__hint">{{ $hint }}</div>
    @endif

    @if($extra)
        {{ $extra }}
    @endif
</div>
