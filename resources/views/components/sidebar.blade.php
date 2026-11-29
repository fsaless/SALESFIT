@php
    /** @var string $active */
    $active ??= 'dashboard';
    $hasPngLogo = file_exists(public_path('images/brand/logo-sales-fit.png'));
    $logoUrl    = $hasPngLogo ? asset('images/brand/logo-sales-fit.png') : asset('images/brand/logo-sales-fit.svg');

    $items = [
        'dashboard' => ['route' => 'dashboard', 'label' => 'Início',    'icon' => 'home'],
        'workouts'  => ['route' => 'workouts',  'label' => 'Treinos',   'icon' => 'dumbbell'],
        'progress'  => ['route' => 'progress',  'label' => 'Progresso', 'icon' => 'chart'],
        'profile'   => ['route' => 'profile',   'label' => 'Perfil',     'icon' => 'user'],
    ];
@endphp

<aside class="sf-sidebar" aria-label="Navegação lateral">
    <a href="{{ route('dashboard') }}" class="sf-brand sf-sidebar__brand" aria-label="SALES FIT — Início">
        <img class="sf-brand__logo" src="{{ $logoUrl }}" alt="SALES FIT" height="34">
        <span class="sf-brand__name">SALES<b>FIT</b></span>
    </a>

    <nav class="sf-sidebar__nav" aria-label="Seções">
        @foreach($items as $key => $item)
            <a class="sf-sidebar__item {{ $active === $key ? 'sf-sidebar__item--active' : '' }}"
               href="{{ route($item['route']) }}"
               {{ $active === $key ? 'aria-current="page"' : '' }}>
                <x-icon name="{{ $item['icon'] }}" />
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="sf-sidebar__footer">
        <div class="sf-sidebar__user-row">
            <span class="sf-avatar sf-sidebar__user-avatar"><x-icon name="user" /></span>
            <div class="sf-sidebar__user-info">
                <div class="sf-sidebar__user-name">{{ Auth::user()->name ?? 'Atleta' }}</div>
                <div class="sf-sidebar__user-email">{{ Auth::user()->email ?? '' }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit"
                    id="sf-logout-btn"
                    class="sf-sidebar__logout">
                Sair
            </button>
        </form>
        <div class="sf-sidebar__copyright">
            SALES FIT © {{ date('Y') }}
        </div>
    </div>
</aside>
