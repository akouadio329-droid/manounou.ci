@php($prestataire = $user->prestataire)

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-4">

        <h5 class="fw-bold mb-1">Mon profil professionnel</h5>
        <p class="text-muted small mb-3">Ces informations sont visibles par les familles.</p>

        <form method="POST" action="{{ route('prestataire.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('patch')

            <div class="row g-3">

                <div class="col-md-6">
                    <x-input-label for="prenoms" value="Prénoms" />
                    <x-text-input id="prenoms" type="text" name="prenoms" class="w-100" :value="old('prenoms', $prestataire->prenoms)" required />
                    <x-input-error :messages="$errors->get('prenoms')" />
                </div>

                <div class="col-md-6">
                    <x-input-label for="nom" value="Nom" />
                    <x-text-input id="nom" type="text" name="nom" class="w-100" :value="old('nom', $prestataire->nom)" required />
                    <x-input-error :messages="$errors->get('nom')" />
                </div>

                <div class="col-md-6">
                    <x-input-label for="telephone" value="Téléphone" />
                    <x-text-input id="telephone" type="text" name="telephone" class="w-100" :value="old('telephone', $prestataire->telephone)" required />
                    <x-input-error :messages="$errors->get('telephone')" />
                </div>

                <div class="col-md-6">
                    <x-input-label for="type_service" value="Type de service" />
                    <select id="type_service" name="type_service" class="form-select" required>
                        <option value="NOUNOU" {{ old('type_service', $prestataire->type_service) === 'NOUNOU' ? 'selected' : '' }}>Nounou</option>
                        <option value="SERVANTE" {{ old('type_service', $prestataire->type_service) === 'SERVANTE' ? 'selected' : '' }}>Servante</option>
                    </select>
                    <x-input-error :messages="$errors->get('type_service')" />
                </div>

                <div class="col-md-6">
                    <x-input-label for="experience_annees" value="Années d'expérience" />
                    <x-text-input id="experience_annees" type="number" min="0" max="60" name="experience_annees" class="w-100" :value="old('experience_annees', $prestataire->experience_annees)" required />
                    <x-input-error :messages="$errors->get('experience_annees')" />
                </div>

                <div class="col-md-6">
                    <x-input-label for="ville" value="Ville" />
                    <select id="ville" name="ville" class="form-select" required>
                        @foreach(config('ivoire.villes') as $ville)
                            <option value="{{ $ville }}" {{ old('ville', $prestataire->ville) === $ville ? 'selected' : '' }}>
                                {{ $ville }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('ville')" />
                </div>

                <div class="col-md-6">
                    <x-input-label for="quartier" value="Quartier (facultatif)" />
                    <x-text-input id="quartier" type="text" name="quartier" class="w-100" :value="old('quartier', $prestataire->quartier)" />
                    <x-input-error :messages="$errors->get('quartier')" />
                </div>

                <div class="col-md-6">
                    <x-input-label for="tarif_periode" value="Je souhaite être payé(e)..." />
                    <select id="tarif_periode" name="tarif_periode" class="form-select" required>
                        <option value="JOURNALIER" {{ old('tarif_periode', $prestataire->tarif_periode) === 'JOURNALIER' ? 'selected' : '' }}>Par jour</option>
                        <option value="MENSUEL" {{ old('tarif_periode', $prestataire->tarif_periode) === 'MENSUEL' ? 'selected' : '' }}>Par mois</option>
                    </select>
                    <x-input-error :messages="$errors->get('tarif_periode')" />
                </div>

                <div class="col-md-6">
                    <x-input-label for="tarif_montant" value="Tarif souhaité (FCFA)" />
                    <x-text-input id="tarif_montant" type="number" min="0" name="tarif_montant" class="w-100" :value="old('tarif_montant', $prestataire->tarif_montant)" required />
                    <x-input-error :messages="$errors->get('tarif_montant')" />
                </div>

                <div class="col-md-6">
                    <x-input-label value="CV actuel" />
                    <div class="mb-1">
                        @if($prestataire->cv_path)
                            <a href="{{ asset('storage/'.$prestataire->cv_path) }}" target="_blank" class="text-decoration-none">
                                <i class="bi bi-file-earmark-pdf me-1"></i>Voir mon CV actuel
                            </a>
                        @else
                            <span class="text-muted small">Aucun CV</span>
                        @endif
                    </div>
                    <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                    <p class="form-text small text-muted mb-0">Laissez vide pour conserver le CV actuel.</p>
                    <x-input-error :messages="$errors->get('cv')" />
                </div>

                <div class="col-md-6">
                    <x-input-label value="Photo de profil actuelle" />
                    <div class="mb-1">
                        <x-prestataire-avatar :prestataire="$prestataire" />
                    </div>
                    <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png">
                    <p class="form-text small text-muted mb-0">Laissez vide pour conserver la photo actuelle.</p>
                    <x-input-error :messages="$errors->get('photo')" />
                </div>

                <div class="col-12">
                    <x-input-label for="description" value="Présentez-vous en quelques mots (facultatif)" />
                    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $prestataire->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>

            </div>

            <button type="submit" class="btn btn-brand mt-3">Enregistrer mon profil</button>

        </form>

    </div>

</div>
