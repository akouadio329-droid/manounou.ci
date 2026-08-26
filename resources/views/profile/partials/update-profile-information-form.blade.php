<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-4">

        <h5 class="fw-bold mb-1">Mon compte</h5>
        <p class="text-muted small mb-3">Vos informations de connexion.</p>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            @if($user->estPrestataire())

                <p class="text-muted small">
                    Votre nom, téléphone et ville se modifient dans la section
                    « Mon profil professionnel » ci-dessous.
                </p>

                <input type="hidden" name="name" value="{{ $user->name }}">

            @else

                <div class="mb-3">
                    <x-input-label for="name" value="Nom complet" />
                    <x-text-input id="name" name="name" type="text" class="w-100" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                    <x-input-error class="mt-1" :messages="$errors->get('name')" />
                </div>

                <div class="mb-3">
                    <x-input-label for="telephone" value="Téléphone" />
                    <x-text-input id="telephone" name="telephone" type="text" class="w-100" :value="old('telephone', $user->telephone)" required />
                    <x-input-error class="mt-1" :messages="$errors->get('telephone')" />
                </div>

                <div class="mb-3">
                    <x-input-label for="ville" value="Ville" />
                    <select id="ville" name="ville" class="form-select" required>
                        @foreach(config('ivoire.villes') as $ville)
                            <option value="{{ $ville }}" {{ old('ville', $user->ville) === $ville ? 'selected' : '' }}>
                                {{ $ville }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-1" :messages="$errors->get('ville')" />
                </div>

            @endif

            <div class="mb-3">
                <x-input-label for="email" value="Adresse email" />
                <x-text-input id="email" name="email" type="email" class="w-100" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-1" :messages="$errors->get('email')" />
            </div>

            <button type="submit" class="btn btn-brand">Enregistrer</button>

            @if (session('status') === 'profile-updated')
                <span class="text-success small ms-2">Enregistré.</span>
            @endif

        </form>

    </div>

</div>
