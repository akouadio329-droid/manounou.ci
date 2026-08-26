<x-app-layout>

    <x-slot name="header">
        <h2 class="fw-bold mb-0" style="color: var(--brand-pink);">
            Mon tableau de bord
        </h2>
    </x-slot>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(isset($prestataire) && $prestataire)

        {{-- ======================================================
             TABLEAU DE BORD PRESTATAIRE (NOUNOU / SERVANTE)
        ======================================================= --}}

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start mb-3 gap-3">

                    <div class="d-flex align-items-center gap-3">

                        <x-prestataire-avatar :prestataire="$prestataire" />

                        <div>
                            <h4 class="fw-bold mb-1">
                                {{ $prestataire->prenoms }} {{ $prestataire->nom }}
                            </h4>

                            <span class="badge {{ $prestataire->type_service === 'NOUNOU' ? 'badge-type-nounou' : 'badge-type-servante' }}">
                                {{ $prestataire->type_service === 'NOUNOU' ? 'Nounou' : 'Servante' }}
                            </span>

                            <div class="mt-1">
                                <x-stars :note="$prestataire->avis_avg_note" :count="$prestataire->avis_count" />
                            </div>
                        </div>

                    </div>

                    <div class="text-end">

                        <span class="badge {{ $prestataire->disponible ? 'bg-success' : 'bg-secondary' }} d-block mb-2">
                            {{ $prestataire->disponible ? 'Profil visible par les familles' : 'Profil masqué' }}
                        </span>

                        <form method="POST" action="{{ route('disponibilite.update') }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $prestataire->disponible ? 'btn-outline-secondary' : 'btn-brand' }}">
                                {{ $prestataire->disponible ? 'Masquer mon profil' : 'Rendre mon profil visible' }}
                            </button>
                        </form>

                    </div>

                </div>

                <hr>

                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="text-muted small">Ville</div>
                        <div class="fw-bold">
                            {{ $prestataire->ville }}
                            @if($prestataire->quartier) — {{ $prestataire->quartier }} @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Téléphone</div>
                        <div class="fw-bold">{{ $prestataire->telephone }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Expérience</div>
                        <div class="fw-bold">{{ $prestataire->experience_annees }} an(s)</div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Tarif</div>
                        <div class="fw-bold">{{ $prestataire->tarifFormatte() }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">CV</div>
                        <div>
                            @if($prestataire->cv_path)
                                <a href="{{ asset('storage/'.$prestataire->cv_path) }}" target="_blank" class="fw-bold text-decoration-none">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>Voir mon CV
                                </a>
                            @else
                                <span class="text-muted">Aucun CV</span>
                            @endif
                        </div>
                    </div>

                </div>

                @if($prestataire->description)
                    <hr>
                    <div class="text-muted small mb-1">Description</div>
                    <p class="mb-0">{{ $prestataire->description }}</p>
                @endif

            </div>

        </div>

        <div class="card border-0 shadow-sm mt-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">Demandes de contact reçues</h5>

                @forelse($demandes as $demande)

                    <div class="border rounded-3 p-3 mb-3">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                            <div>
                                <div class="fw-bold">{{ $demande->client->name }}</div>
                                <div class="text-muted small">
                                    <i class="bi bi-telephone me-1"></i>{{ $demande->client->telephone }}
                                    &nbsp;&middot;&nbsp;
                                    <i class="bi bi-envelope me-1"></i>{{ $demande->client->email }}
                                </div>
                            </div>

                            <span class="badge {{ match($demande->statut) {
                                'ACCEPTEE' => 'bg-success',
                                'REFUSEE' => 'bg-secondary',
                                default => 'bg-warning text-dark',
                            } }}">
                                {{ match($demande->statut) {
                                    'ACCEPTEE' => 'Acceptée',
                                    'REFUSEE' => 'Refusée',
                                    default => 'En attente',
                                } }}
                            </span>

                        </div>

                        @if($demande->message)
                            <p class="small mt-2 mb-2">{{ $demande->message }}</p>
                        @endif

                        <div class="text-muted small mb-2">
                            Reçue le {{ $demande->created_at->format('d/m/Y à H:i') }}
                        </div>

                        @if($demande->statut === 'EN_ATTENTE')
                            <div class="d-flex gap-2">

                                <form method="POST" action="{{ route('demandes.update', $demande) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="ACCEPTEE">
                                    <button type="submit" class="btn btn-brand btn-sm">
                                        <i class="bi bi-check-lg me-1"></i>Accepter
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('demandes.update', $demande) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="REFUSEE">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                                        Refuser
                                    </button>
                                </form>

                            </div>
                        @endif

                    </div>

                @empty

                    <p class="text-muted mb-0">Vous n'avez reçu aucune demande de contact pour le moment.</p>

                @endforelse

            </div>

        </div>

    @else

        {{-- ======================================================
             TABLEAU DE BORD CLIENT (FAMILLE)
        ======================================================= --}}

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4 text-center">

                <i class="bi bi-house-heart-fill display-4 mb-3" style="color: var(--brand-pink);"></i>

                <h4 class="fw-bold">Bienvenue {{ auth()->user()->name }} !</h4>

                <p class="text-muted mb-4">
                    Consultez dès maintenant les profils de nounous et servantes disponibles.
                </p>

                <a href="{{ route('prestataires.index') }}" class="btn btn-brand btn-lg">
                    <i class="bi bi-search me-1"></i> Voir les offres disponibles
                </a>

            </div>

        </div>

        <div class="card border-0 shadow-sm mt-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">Mes demandes de contact</h5>

                @forelse($demandesEnvoyees as $demande)

                    <div class="border rounded-3 p-3 mb-3">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                            <div class="d-flex align-items-center gap-2">

                                <x-prestataire-avatar :prestataire="$demande->prestataire" />

                                <div>
                                <a href="{{ route('prestataires.show', $demande->prestataire) }}" class="fw-bold text-decoration-none">
                                    {{ $demande->prestataire->prenoms }} {{ $demande->prestataire->nom }}
                                </a>
                                <div class="text-muted small">
                                    {{ $demande->prestataire->type_service === 'NOUNOU' ? 'Nounou' : 'Servante' }}
                                    &nbsp;&middot;&nbsp;
                                    {{ $demande->prestataire->ville }}
                                </div>
                                </div>

                            </div>

                            <span class="badge {{ match($demande->statut) {
                                'ACCEPTEE' => 'bg-success',
                                'REFUSEE' => 'bg-secondary',
                                default => 'bg-warning text-dark',
                            } }}">
                                {{ match($demande->statut) {
                                    'ACCEPTEE' => 'Acceptée',
                                    'REFUSEE' => 'Refusée',
                                    default => 'En attente',
                                } }}
                            </span>

                        </div>

                        <div class="text-muted small mt-2">
                            Envoyée le {{ $demande->created_at->format('d/m/Y à H:i') }}
                        </div>

                        @if($demande->statut === 'ACCEPTEE')
                            <div class="small mt-2">
                                <i class="bi bi-telephone me-1"></i>
                                Vous pouvez la/le joindre au
                                <a href="tel:{{ $demande->prestataire->telephone }}" class="fw-bold text-decoration-none">
                                    {{ $demande->prestataire->telephone }}
                                </a>
                            </div>
                        @endif

                    </div>

                @empty

                    <p class="text-muted mb-0">Vous n'avez envoyé aucune demande de contact pour le moment.</p>

                @endforelse

            </div>

        </div>

    @endif

</x-app-layout>
