<x-guest-layout>

    <h4 class="mb-2 fw-bold text-center">Vous êtes déjà connecté(e)</h4>

    <p class="text-muted text-center small mb-4">
        Vous êtes connecté(e) avec le compte <strong>{{ auth()->user()->name }}</strong>
        ({{ auth()->user()->estClient() ? 'famille' : 'nounou / servante' }}).
        Pour créer un nouveau compte, déconnectez-vous d'abord.
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-brand w-100 py-2">
            Se déconnecter et créer un nouveau compte
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none small">
            Ou continuer vers mon tableau de bord
        </a>
    </div>

</x-guest-layout>
