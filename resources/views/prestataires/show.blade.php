<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $prestataire->prenoms }} {{ $prestataire->nom }} &mdash; manounou.ci</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <link href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}" rel="stylesheet">

    <style>

        .site-header {
            padding: 22px 0;
        }

        .site-header a.brand {
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.2rem;
        }

        .profile-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
        }

    </style>

</head>

<body>

    <div class="site-header">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">

            <a href="{{ route('home') }}" class="brand">
                <i class="bi bi-house-heart-fill me-2"></i>manounou.ci
            </a>

            <div class="d-flex gap-2">

                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-speedometer2 me-1"></i>Mon tableau de bord
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-brand btn-sm">
                        S'inscrire
                    </a>
                @endauth

            </div>

        </div>
    </div>

    <div class="container py-4">

        <a href="{{ route('prestataires.index') }}" class="d-inline-block mb-3 text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Retour à la recherche
        </a>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4">

            <div class="col-lg-8">

                <div class="card profile-card">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-start mb-3 gap-3">

                            <div class="d-flex align-items-center gap-3">

                                <x-prestataire-avatar :prestataire="$prestataire" size="large" />

                                <div>
                                    <h3 class="fw-bold mb-1">
                                        {{ $prestataire->prenoms }} {{ $prestataire->nom }}
                                    </h3>

                                    <span class="badge {{ $prestataire->type_service === 'NOUNOU' ? 'badge-type-nounou' : 'badge-type-servante' }}">
                                        {{ $prestataire->type_service === 'NOUNOU' ? 'Nounou' : 'Servante' }}
                                    </span>

                                    <div class="mt-1">
                                        <x-stars :note="$prestataire->avis_avg_note" :count="$prestataire->avis_count" />
                                    </div>
                                </div>

                            </div>

                            <span class="tarif">
                                {{ $prestataire->tarifFormatte() }}
                            </span>

                        </div>

                        <p class="text-muted mb-3">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ $prestataire->ville }}
                            @if($prestataire->quartier)
                                &mdash; {{ $prestataire->quartier }}
                            @endif
                        </p>

                        <div class="row g-3 mb-3">

                            <div class="col-md-6">
                                <div class="text-muted small">Expérience</div>
                                <div class="fw-bold">{{ $prestataire->experience_annees }} an(s)</div>
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted small">Téléphone</div>
                                <div class="fw-bold">
                                    <a href="tel:{{ $prestataire->telephone }}" class="text-decoration-none">
                                        {{ $prestataire->telephone }}
                                    </a>
                                </div>
                            </div>

                        </div>

                        @if($prestataire->description)
                            <hr>
                            <div class="text-muted small mb-1">Présentation</div>
                            <p class="mb-0">{{ $prestataire->description }}</p>
                        @endif

                    </div>

                </div>

                <div class="card profile-card mt-4">

                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">
                            Avis des familles
                            <x-stars :note="$prestataire->avis_avg_note" :count="$prestataire->avis_count" />
                        </h5>

                        @auth
                            @if($peutNoter)

                                <form method="POST" action="{{ route('avis.store', $prestataire) }}" class="border rounded-3 p-3 mb-4">
                                    @csrf

                                    <label class="form-label small fw-bold d-block mb-2">
                                        {{ $avisExistant ? 'Modifier ma note' : 'Noter cette personne' }}
                                    </label>

                                    <select name="note" class="form-select mb-2" required>
                                        <option value="">Choisir une note...</option>
                                        @for($i = 5; $i >= 1; $i--)
                                            <option value="{{ $i }}" {{ old('note', $avisExistant->note ?? null) == $i ? 'selected' : '' }}>
                                                {{ $i }} {{ $i > 1 ? 'étoiles' : 'étoile' }}
                                            </option>
                                        @endfor
                                    </select>
                                    <x-input-error :messages="$errors->get('note')" />

                                    <textarea
                                        name="commentaire"
                                        class="form-control mb-2"
                                        rows="2"
                                        placeholder="Votre commentaire (facultatif)"
                                    >{{ old('commentaire', $avisExistant->commentaire ?? '') }}</textarea>
                                    <x-input-error :messages="$errors->get('commentaire')" />

                                    <button type="submit" class="btn btn-brand btn-sm mt-1">
                                        {{ $avisExistant ? 'Mettre à jour mon avis' : 'Envoyer mon avis' }}
                                    </button>
                                </form>

                            @elseif(auth()->user()->estClient())

                                <p class="text-muted small">
                                    Vous pourrez noter cette personne une fois qu'une de vos demandes de contact
                                    aura été acceptée.
                                </p>

                            @endif
                        @endauth

                        @forelse($avisListe as $avis)

                            <div class="border-top pt-3 {{ !$loop->last ? 'mb-3' : '' }}">

                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <span class="fw-bold">{{ $avis->client->name }}</span>
                                    <x-stars :note="$avis->note" />
                                </div>

                                @if($avis->commentaire)
                                    <p class="small mb-1 mt-1">{{ $avis->commentaire }}</p>
                                @endif

                                <div class="text-muted small">
                                    {{ $avis->created_at->format('d/m/Y') }}
                                </div>

                            </div>

                        @empty

                            <p class="text-muted small mb-0">Aucun avis pour le moment.</p>

                        @endforelse

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card profile-card">

                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">Contacter</h5>

                        @guest

                            <p class="text-muted small">
                                Connectez-vous en tant que famille pour envoyer une demande de contact.
                            </p>

                            <a href="{{ route('login') }}" class="btn btn-outline-brand w-100 mb-2">
                                Se connecter
                            </a>

                            <a href="{{ route('register.client') }}" class="btn btn-brand w-100">
                                Créer un compte famille
                            </a>

                        @else

                            @if(auth()->user()->estPrestataire())

                                <p class="text-muted small mb-0">
                                    Seules les familles peuvent envoyer une demande de contact.
                                </p>

                            @elseif($demandeExistante && $demandeExistante->statut === 'EN_ATTENTE')

                                <div class="alert alert-warning small mb-0">
                                    <i class="bi bi-hourglass-split me-1"></i>
                                    Demande envoyée le {{ $demandeExistante->created_at->format('d/m/Y') }},
                                    en attente de réponse.
                                </div>

                            @elseif($demandeExistante && $demandeExistante->statut === 'ACCEPTEE')

                                <div class="alert alert-success small mb-0">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Votre demande a été acceptée le {{ $demandeExistante->updated_at->format('d/m/Y') }}.
                                    Vous pouvez contacter directement cette personne.
                                </div>

                            @else

                                @if($demandeExistante && $demandeExistante->statut === 'REFUSEE')
                                    <div class="alert alert-secondary small">
                                        Votre précédente demande a été refusée. Vous pouvez en envoyer une nouvelle.
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('demandes.store', $prestataire) }}">
                                    @csrf

                                    <textarea
                                        name="message"
                                        class="form-control mb-2"
                                        rows="3"
                                        placeholder="Présentez brièvement votre besoin (facultatif)"
                                    >{{ old('message') }}</textarea>
                                    <x-input-error :messages="$errors->get('message')" />

                                    <button type="submit" class="btn btn-brand w-100 mt-2">
                                        <i class="bi bi-send me-1"></i> Envoyer une demande de contact
                                    </button>
                                </form>

                            @endif

                        @endguest

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
