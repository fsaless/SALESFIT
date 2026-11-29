<x-guest-layout>
    <div class="sf-auth-field" style="margin-bottom: var(--sf-space-4);">
        <p style="font-size: var(--sf-fs-sm); color: var(--sf-text-muted); line-height: 1.6;">
            Esqueceu sua senha? Sem problema. Informe seu email e enviaremos um link para redefinir.
        </p>
    </div>

    @if (session('status'))
        <div class="sf-auth-status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="sf-guest__form">
        @csrf

        <div class="sf-auth-field">
            <label class="sf-auth-field__label" for="email">Email</label>
            <input class="sf-auth-field__input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="seu@email.com">
            @error('email')
                <span class="sf-auth-field__error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="sf-auth-btn">Enviar link de redefinição</button>

        <div class="sf-auth-links">
            <a class="sf-auth-link sf-auth-link--accent" href="{{ route('login') }}">
                Voltar ao login
            </a>
        </div>
    </form>
</x-guest-layout>
