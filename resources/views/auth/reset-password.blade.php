<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}" class="sf-guest__form">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="email">Email</label>
            <input class="sf-auth-field__input" id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" placeholder="seu@email.com">
            @error('email')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="password">Nova senha</label>
            <input class="sf-auth-field__input" id="password" type="password" name="password" required autocomplete="new-password" placeholder="Mínimo 8 caracteres">
            @error('password')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="password_confirmation">Confirmar senha</label>
            <input class="sf-auth-field__input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repita a senha">
            @error('password_confirmation')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="sf-auth-btn">Redefinir senha</button>
    </form>
</x-guest-layout>
