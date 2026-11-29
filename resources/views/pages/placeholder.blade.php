@extends('layouts.app', ['active' => $active])

@php
    $icons = [
        'dumbbell' => 'dumbbell',
        'chart'    => 'chart',
        'user'     => 'user',
        'spark'    => 'spark',
    ];
    $iconKey = $icons[$icon ?? 'spark'] ?? 'spark';
@endphp

@section('title', $title . ' — SALES FIT')

@section('content')
<div class="sf-container">
    <section class="sf-greeting sf-rise">
        <h1 class="sf-greeting__title">{{ $title }}</h1>
        <p class="sf-greeting__sub">{{ $subtitle }}</p>
    </section>

    <section class="sf-rise sf-rise-1">
        <div class="sf-placeholder">
            <div class="sf-placeholder__icon"><x-icon name="{{ $iconKey }}" /></div>
            <h2 class="sf-placeholder__title">Em desenvolvimento</h2>
            <p class="sf-placeholder__text">
                Esta seção faz parte da próxima etapa do SALES FIT. A navegação já está preparada
                e os dados demonstrativos do Dashboard serão conectados aqui nas próximas versões.
            </p>
            <div class="sf-placeholder__pill">Etapa 2 · Em breve</div>

            <div style="margin-top: var(--sf-space-7);">
                <a class="sf-section__link" href="{{ route('dashboard') }}">← Voltar ao início</a>
            </div>
        </div>
    </section>
</div>
@endsection
