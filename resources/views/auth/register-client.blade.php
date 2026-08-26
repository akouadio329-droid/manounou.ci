<x-guest-layout>

    <h4 class="mb-2 fw-bold text-center">Inscription — Famille</h4>

    <p class="text-muted text-center small mb-4">
        Créez votre compte pour consulter les profils disponibles.
    </p>

    <form method="POST" action="{{ route('register.client') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="name" value="Nom complet" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="mb-3">
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="mb-3">
            <x-input-label for="telephone" value="Téléphone" />
            <x-text-input id="telephone" type="text" name="telephone" :value="old('telephone')" required placeholder="07 00 00 00 00" />
            <x-input-error :messages="$errors->get('telephone')" />
        </div>

        <div class="mb-3">
            <x-input-label for="ville" value="Ville" />
            <select id="ville" name="ville" class="form-select" required>
                <option value="">Choisir une ville...</option>
                @foreach(config('ivoire.villes') as $ville)
                    <option value="{{ $ville }}" {{ old('ville') === $ville ? 'selected' : '' }}>
                        {{ $ville }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('ville')" />
        </div>

        <div class="mb-3">
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <p class="form-text small text-muted mb-0">Au moins 8 caractères, avec des lettres et des chiffres.</p>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="mb-3">
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="d-grid mt-4">
            <x-primary-button class="py-2">
                Créer mon compte
            </x-primary-button>
        </div>

    </form>

    <hr class="my-4">

    <p class="text-center small mb-0">
        Déjà inscrit(e) ?
        <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Se connecter</a>
    </p>

</x-guest-layout>
