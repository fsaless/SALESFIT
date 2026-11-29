<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="sf-guest__form">
        @csrf

        {{-- Name --}}
        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="name">Nome</label>
            <input class="sf-auth-field__input" id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Seu nome">
            @error('name')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Email --}}
        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="email">Email</label>
            <input class="sf-auth-field__input" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="seu@email.com">
            @error('email')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Password --}}
        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="password">Senha</label>
            <input class="sf-auth-field__input" id="password" type="password" name="password" required autocomplete="new-password" placeholder="Mínimo 8 caracteres">
            @error('password')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="password_confirmation">Confirmar senha</label>
            <input class="sf-auth-field__input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repita a senha">
            @error('password_confirmation')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="sf-auth-btn">Criar conta</button>

        {{-- Links --}}
        <div class="sf-auth-links">
            <a class="sf-auth-link sf-auth-link--accent" href="{{ route('login') }}">
                Já tenho conta
            </a>
        </div>
    </form>
</x-guest-layout>
