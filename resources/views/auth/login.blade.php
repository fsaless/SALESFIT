<x-guest-layout>
    {{-- Session Status --}}
    @if (session('status'))
        <div class="sf-auth-status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="sf-guest__form">
        @csrf

        {{-- Email --}}
        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="email">Email</label>
            <input class="sf-auth-field__input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="seu@email.com">
            @error('email')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Password --}}
        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="password">Senha</label>
            <input class="sf-auth-field__input" id="password" type="password" name="password" required autocomplete="current-password" placeholder="Sua senha">
            @error('password')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Remember Me --}}
        <label class="sf-auth-check">
            <input class="sf-auth-check__input" id="remember_me" type="checkbox" name="remember">
            <span class="sf-auth-check__label">Lembrar de mim</span>
        </label>

        {{-- Submit --}}
        <button type="submit" class="sf-auth-btn">Entrar</button>

        {{-- Links --}}
        <div class="sf-auth-links">
            @if (Route::has('password.request'))
                <a class="sf-auth-link" href="{{ route('password.request') }}">
                    Esqueceu sua senha?
                </a>
            @endif

            <a class="sf-auth-link sf-auth-link--accent" href="{{ route('register') }}">
                Criar conta
            </a>
        </div>
    </form>
</x-guest-layout>
