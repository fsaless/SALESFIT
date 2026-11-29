@php
    /** @var string $active */
    $active ??= 'dashboard';
@endphp

@php
    $hasPngLogo   = file_exists(public_path('images/brand/logo-sales-fit.png'));
    $fallbackLogo = $hasPngLogo ? null : asset('images/brand/logo-sales-fit.svg');
@endphp

<header class="sf-header">
    <a href="{{ route('dashboard') }}" class="sf-brand" aria-label="SALES FIT — Início">
        @if($hasPngLogo)
            <img class="sf-brand__logo" src="{{ asset('images/brand/logo-sales-fit.png') }}" alt="SALES FIT" height="36">
        @else
            <img class="sf-brand__logo" src="{{ $fallbackLogo }}" alt="SALES FIT" height="36">
        @endif
    </a>

    <div class="sf-header__actions">
        <button class="sf-icon-btn sf-notification" type="button" aria-label="Notificações" title="Notificações">
            <x-icon name="bell" />
            <span class="sf-notification__dot" aria-hidden="true"></span>
        </button>
        <a href="{{ route('profile') }}" class="sf-avatar" aria-label="Perfil" title="Perfil">
            @auth
                @if(Auth::user()->avatar)
                    <img src="{{ asset(Storage::url(Auth::user()->avatar)) }}" alt="{{ Auth::user()->name }}">
                @else
                    <x-icon name="user" />
                @endif
            @else
                <x-icon name="user" />
            @endauth
        </a>
    </div>
</header>
