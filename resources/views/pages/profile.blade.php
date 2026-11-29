@extends('layouts.app', ['active' => $active])

@section('title', 'Perfil — SALES FIT')

@section('content')
<div class="sf-container">

    {{-- Header --}}
    <section class="sf-greeting sf-rise">
        <h1 class="sf-greeting__title">PERFIL</h1>
    </section>

    {{-- Hero: Avatar + Name --}}
    <section class="sf-profile__hero sf-rise sf-rise-1">
        <div class="sf-profile__avatar">
            @if(Auth::user()->avatar)
                <img class="sf-profile__avatar-img" src="{{ asset(Storage::url(Auth::user()->avatar)) }}" alt="{{ $userName }}">
            @else
                <span class="sf-profile__avatar-letter">{{ $userInitial }}</span>
            @endif
        </div>
        <h2 class="sf-profile__name">{{ $userName }}</h2>
        <p class="sf-profile__role">Atleta SALES FIT</p>
        <p class="sf-profile__quote">"Constância gera resultado."</p>
    </section>

    {{-- Status feedback --}}
    @if(session('status'))
        <div class="sf-profile__toast sf-rise sf-rise-1" id="sf-toast">
            @if(session('status') === 'profile-updated')
                <span class="sf-profile__toast-icon">&#10003;</span> Perfil atualizado com sucesso.
            @elseif(session('status') === 'avatar-updated')
                <span class="sf-profile__toast-icon">&#10003;</span> Foto de perfil atualizada.
            @elseif(session('status') === 'avatar-removed')
                <span class="sf-profile__toast-icon">&#10003;</span> Foto de perfil removida.
            @elseif(session('status') === 'password-updated')
                <span class="sf-profile__toast-icon">&#10003;</span> Senha alterada com sucesso.
            @endif
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="sf-profile__toast sf-profile__toast--error sf-rise sf-rise-1">
            <span class="sf-profile__toast-icon">&#10007;</span>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Summary stats --}}
    <section class="sf-profile__stats sf-rise sf-rise-1">
        <div class="sf-profile__stat">
            <span class="sf-profile__stat-value">{{ $totalCompleted }}</span>
            <span class="sf-profile__stat-label">TREINOS</span>
        </div>
        <div class="sf-profile__stat">
            <span class="sf-profile__stat-value">{{ $totalTimeFormatted }}</span>
            <span class="sf-profile__stat-label">TEMPO TOTAL</span>
        </div>
        <div class="sf-profile__stat">
            <span class="sf-profile__stat-value">{{ $averageDurationFormatted }}</span>
            <span class="sf-profile__stat-label">MÉDIA</span>
        </div>
        <div class="sf-profile__stat sf-profile__stat--accent">
            <span class="sf-profile__stat-value">{{ $completedThisWeek }}</span>
            <span class="sf-profile__stat-label">ESTA SEMANA</span>
        </div>
    </section>

    {{-- Último treino --}}
    <section class="sf-section sf-rise sf-rise-2">
        <h2 class="sf-section__title">ÚLTIMO TREINO</h2>
        @if($lastWorkout)
            <div class="sf-profile__last">
                <div class="sf-profile__last-main">
                    <span class="sf-profile__last-name">{{ $lastWorkout['name'] }}</span>
                    <span class="sf-profile__last-meta">{{ $lastWorkout['date_br'] }} &bull; {{ $lastWorkout['time'] }}</span>
                </div>
                <span class="sf-profile__last-duration">{{ $lastWorkout['duration'] }}</span>
            </div>
            <a class="sf-profile__last-link" href="{{ route('workouts.show', $lastWorkout['workout_id']) }}">
                VER TREINO <span class="sf-profile__last-arrow">&rarr;</span>
            </a>
        @else
            <div class="sf-profile__empty">
                <div class="sf-profile__empty-icon"><x-icon name="dumbbell" /></div>
                <p class="sf-profile__empty-title">Ainda não há treinos concluídos.</p>
                <p class="sf-profile__empty-sub">Comece seu primeiro treino para acompanhar seu progresso.</p>
                <a class="sf-profile__empty-link" href="{{ route('workouts') }}">Ir para treinos →</a>
            </div>
        @endif
    </section>

    {{-- Editar Perfil --}}
    <section class="sf-section sf-rise sf-rise-2">
        <h2 class="sf-section__title">EDITAR PERFIL</h2>
        <form method="POST" action="{{ route('profile.update') }}" class="sf-profile__form">
            @csrf
            @method('PATCH')

            <div class="sf-profile__field">
                <label class="sf-profile__field-label" for="name">NOME</label>
                <input class="sf-profile__field-input" id="name" type="text" name="name"
                       value="{{ old('name', $userName) }}" required autofocus autocomplete="name" placeholder="Seu nome">
                @error('name')
                    <span class="sf-profile__field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="sf-profile__field">
                <label class="sf-profile__field-label" for="email">EMAIL</label>
                <input class="sf-profile__field-input" id="email" type="email" name="email"
                       value="{{ old('email', $userEmail) }}" required autocomplete="username" placeholder="seu@email.com">
                @error('email')
                    <span class="sf-profile__field-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="sf-btn sf-btn--primary">SALVAR ALTERAÇÕES</button>
        </form>
    </section>

    {{-- Foto de Perfil --}}
    <section class="sf-section sf-rise sf-rise-3">
        <h2 class="sf-section__title">FOTO DE PERFIL</h2>
        <div class="sf-profile__avatar-upload">
            <div class="sf-profile__avatar-preview" id="sf-avatar-preview">
                @if(Auth::user()->avatar)
                    <img class="sf-profile__avatar-preview-img" src="{{ asset(Storage::url(Auth::user()->avatar)) }}" alt="Avatar atual">
                @else
                    <span class="sf-profile__avatar-preview-letter">{{ $userInitial }}</span>
                @endif
            </div>

            <form method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data" class="sf-profile__form" id="sf-avatar-form">
                @csrf
                <input type="file" name="avatar" id="sf-avatar-input" accept="image/jpeg,image/png,image/webp" class="sf-profile__file-input">

                <div class="sf-profile__avatar-actions">
                    <label for="sf-avatar-input" class="sf-btn sf-btn--outline">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        SELECIONAR IMAGEM
                    </label>
                    <button type="submit" class="sf-btn sf-btn--primary" id="sf-avatar-submit" disabled>
                        ENVIAR FOTO
                    </button>
                </div>
            </form>

            @if(Auth::user()->avatar)
                <form method="POST" action="{{ route('profile.avatar.destroy') }}" class="sf-profile__form" style="margin-top: var(--sf-space-4);">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="sf-btn sf-btn--danger"
                            onclick="return confirm('Remover sua foto de perfil?')">
                        REMOVER FOTO
                    </button>
                </form>
            @endif
        </div>
    </section>

    {{-- Alterar Senha --}}
    <section class="sf-section sf-rise sf-rise-4">
        <h2 class="sf-section__title">ALTERAR SENHA</h2>
        <form method="POST" action="{{ route('password.update') }}" class="sf-profile__form">
            @csrf
            @method('PUT')

            <div class="sf-profile__field">
                <label class="sf-profile__field-label" for="current_password">SENHA ATUAL</label>
                <input class="sf-profile__field-input" id="current_password" type="password" name="current_password"
                       required autocomplete="current-password" placeholder="Sua senha atual">
                @error('current_password', 'updatePassword')
                    <span class="sf-profile__field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="sf-profile__field">
                <label class="sf-profile__field-label" for="password">NOVA SENHA</label>
                <input class="sf-profile__field-input" id="password" type="password" name="password"
                       required autocomplete="new-password" placeholder="Mínimo 8 caracteres">
                @error('password', 'updatePassword')
                    <span class="sf-profile__field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="sf-profile__field">
                <label class="sf-profile__field-label" for="password_confirmation">CONFIRMAR NOVA SENHA</label>
                <input class="sf-profile__field-input" id="password_confirmation" type="password" name="password_confirmation"
                       required autocomplete="new-password" placeholder="Repita a nova senha">
            </div>

            <button type="submit" class="sf-btn sf-btn--primary">ALTERAR SENHA</button>
        </form>
    </section>

    {{-- Objetivo --}}
    <section class="sf-section sf-rise sf-rise-4">
        <div class="sf-profile__goal">
            <p class="sf-profile__goal-text">Treine com consistência e acompanhe sua evolução.</p>
        </div>
    </section>

    {{-- Sair da conta --}}
    <section class="sf-section sf-rise sf-rise-5">
        <button type="button" class="sf-profile__logout" id="sf-logout-trigger">
            <svg class="sf-profile__logout-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            <span>Sair da conta</span>
        </button>
        <form method="POST" action="{{ route('logout') }}" id="sf-logout-form" style="display:none;">
            @csrf
        </form>
    </section>

</div>
@endsection
