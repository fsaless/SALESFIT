@extends('layouts.app', ['active' => 'workouts'])

@section('title', $exercise->name . ' — SALES FIT')

@section('content')
<div class="sf-container">

    {{-- Top bar: voltar ao treino + nome --}}
    <section class="sf-exdetail__top sf-rise" aria-label="Navegação do exercício">
        <a class="sf-exdetail__back" href="{{ route('workouts.show', $workout) }}"
           aria-label="Voltar ao treino {{ $workout->name }}">
            <x-icon name="arrow" />
            <span>Treino</span>
        </a>
        <h1 class="sf-exdetail__title">{{ $exercise->name }}</h1>
    </section>

    {{-- Imagens de destaque: INÍCIO e PICO --}}
    <section class="sf-exdetail__dual sf-rise sf-rise-1" aria-label="Imagens do exercício {{ $exercise->name }}">
        <div class="sf-exdetail__dual-col">
            <span class="sf-exdetail__dual-label">INÍCIO</span>
            @if($exercise->image_start && file_exists(public_path($exercise->image_start)))
                <img src="{{ asset($exercise->image_start) }}"
                     alt="{{ $exercise->name }} — início"
                     loading="lazy">
            @else
                <div class="sf-exdetail__placeholder">
                    <x-icon name="dumbbell" />
                    <span>Imagem em breve</span>
                </div>
            @endif
        </div>
        <div class="sf-exdetail__dual-col">
            <span class="sf-exdetail__dual-label">PICO</span>
            @if($exercise->image_peak && file_exists(public_path($exercise->image_peak)))
                <img src="{{ asset($exercise->image_peak) }}"
                     alt="{{ $exercise->name }} — pico"
                     loading="lazy">
            @else
                <div class="sf-exdetail__placeholder">
                    <x-icon name="dumbbell" />
                    <span>Imagem em breve</span>
                </div>
            @endif
        </div>
    </section>

    {{-- Nome + grupo muscular --}}
    <section class="sf-exdetail__heading sf-rise sf-rise-1">
        <span class="sf-exdetail__group">{{ $exercise->muscle_group }}</span>
        <h2 class="sf-exdetail__name">{{ $exercise->name }}</h2>
    </section>

    {{-- Informações do exercício (valores específicos do treino) --}}
    <section class="sf-exdetail__info sf-rise sf-rise-2" aria-label="Informações do exercício">
        <div class="sf-exinfo">
            <div class="sf-exinfo__card sf-exinfo__card--accent">
                <span class="sf-exinfo__label">Séries</span>
                <span class="sf-exinfo__value">{{ $exercise->pivot->sets }}</span>
            </div>
            <div class="sf-exinfo__card">
                <span class="sf-exinfo__label">Repetições</span>
                <span class="sf-exinfo__value">{{ $exercise->pivot->reps }}</span>
            </div>
            <div class="sf-exinfo__card">
                <span class="sf-exinfo__label">Descanso</span>
                <span class="sf-exinfo__value">{{ $exercise->pivot->rest_seconds }}s</span>
            </div>
        </div>
    </section>

    {{-- Como executar --}}
    <section class="sf-exdetail__section sf-rise sf-rise-3" aria-label="Como executar">
        <h3 class="sf-exdetail__section-title">Como executar</h3>
        @if($exercise->description)
            <p class="sf-exdetail__text">{{ $exercise->description }}</p>
        @else
            <p class="sf-exdetail__empty">As instruções de execução serão cadastradas em breve.</p>
        @endif
    </section>

    {{-- Dicas --}}
    <section class="sf-exdetail__section sf-rise sf-rise-4" aria-label="Dicas">
        <h3 class="sf-exdetail__section-title">Dicas</h3>
        <p class="sf-exdetail__empty">
            Dicas específicas deste exercício serão adicionadas em uma próxima etapa.
        </p>
    </section>

    {{-- Voltar ao treino --}}
    <div class="sf-exdetail__backbar sf-rise sf-rise-5">
        <a class="sf-btn sf-btn--primary" href="{{ route('workouts.show', $workout) }}">
            <x-icon name="arrow" />
            Voltar ao treino
        </a>
    </div>
</div>
@endsection