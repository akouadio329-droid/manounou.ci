<x-guest-layout class="guest-card-wide">

    <h4 class="mb-2 fw-bold text-center">Inscription — Nounou / Servante</h4>

    <p class="text-muted text-center small mb-4">
        Créez votre profil pour être visible auprès des familles.
    </p>

    <form method="POST" action="{{ route('register.prestataire') }}" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <x-input-label for="prenoms" value="Prénoms" />
                <x-text-input id="prenoms" type="text" name="prenoms" :value="old('prenoms')" required autofocus />
                <x-input-error :messages="$errors->get('prenoms')" />
            </div>

            <div class="col-md-6">
                <x-input-label for="nom" value="Nom" />
                <x-text-input id="nom" type="text" name="nom" :value="old('nom')" required />
                <x-input-error :messages="$errors->get('nom')" />
            </div>

            <div class="col-md-6">
                <x-input-label for="email" value="Adresse email" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <div class="col-md-6">
                <x-input-label for="telephone" value="Téléphone" />
                <x-text-input id="telephone" type="text" name="telephone" :value="old('telephone')" required placeholder="07 00 00 00 00" />
                <x-input-error :messages="$errors->get('telephone')" />
            </div>

            <div class="col-md-6">
                <x-input-label for="password" value="Mot de passe" />
                <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
                <p class="form-text small text-muted mb-0">Au moins 8 caractères, avec des lettres et des chiffres.</p>
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <div class="col-md-6">
                <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            <div class="col-md-6">
                <x-input-label for="type_service" value="Type de service" />
                <select id="type_service" name="type_service" class="form-select" required>
                    <option value="">Choisir...</option>
                    <option value="NOUNOU" {{ old('type_service') === 'NOUNOU' ? 'selected' : '' }}>Nounou</option>
                    <option value="SERVANTE" {{ old('type_service') === 'SERVANTE' ? 'selected' : '' }}>Servante</option>
                </select>
                <x-input-error :messages="$errors->get('type_service')" />
            </div>

            <div class="col-md-6">
                <x-input-label for="experience_annees" value="Années d'expérience" />
                <x-text-input id="experience_annees" type="number" min="0" max="60" name="experience_annees" :value="old('experience_annees')" required />
                <x-input-error :messages="$errors->get('experience_annees')" />
            </div>

            <div class="col-md-6">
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

            <div class="col-md-6">
                <x-input-label for="quartier" value="Quartier (facultatif)" />
                <x-text-input id="quartier" type="text" name="quartier" :value="old('quartier')" />
                <x-input-error :messages="$errors->get('quartier')" />
            </div>

            <div class="col-md-6">
                <x-input-label for="tarif_periode" value="Je souhaite être payé(e)..." />
                <select id="tarif_periode" name="tarif_periode" class="form-select" required>
                    <option value="">Choisir...</option>
                    <option value="JOURNALIER" {{ old('tarif_periode') === 'JOURNALIER' ? 'selected' : '' }}>
                        Par jour
                    </option>
                    <option value="MENSUEL" {{ old('tarif_periode') === 'MENSUEL' ? 'selected' : '' }}>
                        Par mois
                    </option>
                </select>
                <x-input-error :messages="$errors->get('tarif_periode')" />
            </div>

            <div class="col-md-6">
                <x-input-label for="tarif_montant" value="Tarif souhaité (FCFA)" />
                <x-text-input id="tarif_montant" type="number" min="0" name="tarif_montant" :value="old('tarif_montant')" required />
                <x-input-error :messages="$errors->get('tarif_montant')" />
            </div>

            <div class="col-md-6">
                <x-input-label for="cv" value="CV (PDF, DOC ou DOCX, 5 Mo max)" />
                <input id="cv" type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx" required>
                <x-input-error :messages="$errors->get('cv')" />
            </div>

            <div class="col-md-6">
                <x-input-label for="photo" value="Photo de profil (JPG ou PNG, 2 Mo max)" />
                <input id="photo" type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png" required>
                <x-input-error :messages="$errors->get('photo')" />
            </div>

            <div class="col-12">
                <x-input-label for="description" value="Présentez-vous en quelques mots (facultatif)" />
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" />
            </div>

        </div>

        <div class="d-grid mt-4">
            <x-primary-button class="py-2">
                Créer mon profil
            </x-primary-button>
        </div>

    </form>

    <hr class="my-4">

    <p class="text-center small mb-0">
        Déjà inscrit(e) ?
        <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Se connecter</a>
    </p>

</x-guest-layout>
