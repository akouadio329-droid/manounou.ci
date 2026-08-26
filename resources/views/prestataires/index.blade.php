<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>manounou.ci</title>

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

        .site-header h1 {
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0;
        }

        .site-header p {
            margin: 4px 0 0;
            font-size: .85rem;
            color: rgba(255,255,255,.85);
        }

        .filter-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
            margin-top: -25px;
            position: relative;
            z-index: 2;
        }

        .prestataire-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
            height: 100%;
        }

        .prestataire-card .card-body {
            padding: 18px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6C757D;
        }

    </style>

</head>

<body>

    <div class="site-header">
        <div class="container d-flex justify-content-between align-items-start flex-wrap gap-3">

            <div>
                <h1>
                    <a href="{{ route('home') }}" class="text-decoration-none text-white">
                        <i class="bi bi-house-heart-fill me-2"></i>manounou.ci
                    </a>
                </h1>
                <p>Trouvez une nounou ou une aide-ménagère de confiance près de chez vous.</p>
            </div>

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


    <div class="container">

        {{-- ======================================================
             FILTRES
        ======================================================= --}}

        <div class="card filter-card">

            <div class="card-body">

                <form method="GET" class="row g-3 align-items-end">

                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Ville</label>
                        <select name="ville" class="form-select">
                            <option value="">Toutes les villes</option>
                            @foreach($villes as $ville)
                                <option
                                    value="{{ $ville }}"
                                    {{ request('ville') === $ville ? 'selected' : '' }}
                                >
                                    {{ $ville }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Type de service</label>
                        <select name="type_service" class="form-select">
                            <option value="">Tous</option>
                            <option value="NOUNOU" {{ request('type_service') === 'NOUNOU' ? 'selected' : '' }}>
                                Nounou
                            </option>
                            <option value="SERVANTE" {{ request('type_service') === 'SERVANTE' ? 'selected' : '' }}>
                                Servante
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Tarif</label>
                        <select name="tarif_periode" class="form-select">
                            <option value="">Tous</option>
                            <option value="JOURNALIER" {{ request('tarif_periode') === 'JOURNALIER' ? 'selected' : '' }}>
                                Par jour
                            </option>
                            <option value="MENSUEL" {{ request('tarif_periode') === 'MENSUEL' ? 'selected' : '' }}>
                                Par mois
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Tarif max (FCFA)</label>
                        <input
                            type="number"
                            name="tarif_max"
                            class="form-control"
                            placeholder="Ex : 5000"
                            value="{{ request('tarif_max') }}"
                        >
                    </div>

                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-brand">
                            <i class="bi bi-search me-1"></i> Rechercher
                        </button>
                    </div>

                </form>

            </div>

        </div>


        {{-- ======================================================
             RÉSULTATS
        ======================================================= --}}

        <div class="my-4">

            <p class="text-muted mb-3">
                {{ $prestataires->total() }} profil(s) disponible(s)
            </p>

            @if($prestataires->count() > 0)

                <div class="row g-3">

                    @foreach($prestataires as $prestataire)

                        <div class="col-md-4">

                            <div class="card prestataire-card">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-start mb-2">

                                        <div class="d-flex align-items-center gap-2">

                                            <x-prestataire-avatar :prestataire="$prestataire" />

                                            <h5 class="mb-0">
                                                <a href="{{ route('prestataires.show', $prestataire) }}" class="text-decoration-none text-dark">
                                                    {{ $prestataire->prenoms }} {{ $prestataire->nom }}
                                                </a>
                                            </h5>

                                        </div>

                                        <span class="badge {{ $prestataire->type_service === 'NOUNOU' ? 'badge-type-nounou' : 'badge-type-servante' }}">
                                            {{ $prestataire->type_service === 'NOUNOU' ? 'Nounou' : 'Servante' }}
                                        </span>

                                    </div>

                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-geo-alt me-1"></i>
                                        {{ $prestataire->ville }}
                                        @if($prestataire->quartier)
                                            &mdash; {{ $prestataire->quartier }}
                                        @endif
                                    </p>

                                    <div class="mb-2">
                                        <x-stars :note="$prestataire->avis_avg_note" :count="$prestataire->avis_count" />
                                    </div>

                                    <p class="small mb-3">
                                        {{ $prestataire->description }}
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center mb-3">

                                        <span class="small text-muted">
                                            <i class="bi bi-briefcase me-1"></i>
                                            {{ $prestataire->experience_annees }} an(s) d'expérience
                                        </span>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        <span class="tarif">
                                            {{ $prestataire->tarifFormatte() }}
                                        </span>

                                        <a href="{{ route('prestataires.show', $prestataire) }}" class="btn btn-outline-brand btn-sm">
                                            Voir le profil
                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-4">
                    {{ $prestataires->links() }}
                </div>

            @else

                <div class="empty-state">
                    <i class="bi bi-emoji-frown display-4 d-block mb-3"></i>
                    <h5>Aucun profil ne correspond à votre recherche</h5>
                    <p>Essayez d'élargir vos critères (ville, type de service, tarif).</p>
                </div>

            @endif

        </div>

    </div>

</body>

</html>
