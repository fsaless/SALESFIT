@php
    /** @var string $active */
    $active ??= 'dashboard';
    $items = [
        'dashboard' => ['route' => 'dashboard', 'label' => 'Início',   'icon' => 'home'],
        'workouts'  => ['route' => 'workouts',  'label' => 'Treinos',  'icon' => 'dumbbell'],
        'progress'  => ['route' => 'progress',  'label' => 'Progresso','icon' => 'chart'],
        'profile'   => ['route' => 'profile',   'label' => 'Perfil',    'icon' => 'user'],
    ];
@endphp

@if($hasPngLogo ?? file_exists(public_path('images/brand/logo-sales-fit.png')))
    {{-- no logo needed in bottom nav --}}
@endif

<nav class="sf-nav" aria-label="Navegação primária">
    @foreach($items as $key => $item)
        <a class="sf-nav__item {{ $active === $key ? 'sf-nav__item--active' : '' }}"
           href="{{ route($item['route']) }}"
           {{ $active === $key ? 'aria-current="page"' : '' }}>
            <x-icon name="{{ $item['icon'] }}" />
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
