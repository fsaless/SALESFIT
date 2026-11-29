<x-guest-layout>
    <div class="sf-auth-field" style="margin-bottom: var(--sf-space-4);">
        <p style="font-size: var(--sf-fs-sm); color: var(--sf-text-muted); line-height: 1.6;">
            Obrigado por se cadastrar! Antes de começar, verifique seu email clicando no link que enviamos.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="sf-auth-status">
            Um novo link de verificação foi enviado para o email informado no cadastro.
        </div>
    @endif

    <div style="display: flex; flex-direction: column; gap: var(--sf-space-4); margin-top: var(--sf-space-5);">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="sf-auth-btn">Reenviar email de verificação</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sf-auth-link sf-auth-link--accent" style="background: none; border: none; cursor: pointer; font-family: var(--sf-font);">
                Sair
            </button>
        </form>
    </div>
</x-guest-layout>
