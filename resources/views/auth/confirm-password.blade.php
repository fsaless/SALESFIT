<x-guest-layout>
    <div class="sf-auth-field" style="margin-bottom: var(--sf-space-4);">
        <p style="font-size: var(--sf-fs-sm); color: var(--sf-text-muted); line-height: 1.6;">
            Esta é uma área segura. Confirme sua senha para continuar.
        </p>
    </div>

    @if (session('status'))
        <div class="sf-auth-status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.confirm') }}" class="sf-guest__form">
        @csrf

        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="password">Senha</label>
            <input class="sf-auth-field__input" id="password" type="password" name="password" required autocomplete="current-password" placeholder="Sua senha">
            @error('password')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="sf-auth-btn">Confirmar</button>
    </form>
</x-guest-layout>
