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
            padding: 18px 0;
        }

        .site-header a.brand {
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.2rem;
        }

        .hero {
            padding: 70px 0 50px;
            text-align: center;
        }

        .hero h1 {
            font-weight: 800;
            font-size: 2.4rem;
            color: #2a2a2a;
        }

        .hero p {
            font-size: 1.1rem;
            color: #6C757D;
            max-width: 620px;
            margin: 0 auto;
        }

        .choice-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
            height: 100%;
            padding: 10px;
        }

        .choice-card i {
            font-size: 2.2rem;
        }

        .browse-link {
            font-weight: 700;
            text-decoration: none;
        }

        .feature {
            text-align: center;
            padding: 20px;
        }

        .feature i {
            font-size: 1.8rem;
            color: var(--brand-pink);
        }

        .site-footer {
            padding: 25px 0;
            color: #9AA1AC;
            font-size: .85rem;
            text-align: center;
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

    <div class="container">

        <div class="hero">
            <h1>Trouvez une nounou ou une aide-ménagère de confiance</h1>
            <p class="mt-3">
                Une plateforme simple pour mettre en relation les familles avec des nounous
                et des servantes disponibles près de chez elles.
            </p>
        </div>

        @guest

            <div class="row g-4 justify-content-center mb-4">

                <div class="col-md-5">
                    <div class="card choice-card text-center p-4">
                        <i class="bi bi-house-heart mb-3" style="color: var(--brand-pink);"></i>
                        <h5 class="fw-bold">Je cherche une aide à domicile</h5>
                        <p class="text-muted small mb-4">
                            Créez un compte pour consulter les profils disponibles et les contacter.
                        </p>
                        <a href="{{ route('register.client') }}" class="btn btn-brand mt-auto">
                            Je m'inscris comme famille
                        </a>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card choice-card text-center p-4">
                        <i class="bi bi-person-badge-fill mb-3" style="color: var(--brand-green);"></i>
                        <h5 class="fw-bold">Je suis nounou / servante</h5>
                        <p class="text-muted small mb-4">
                            Créez votre profil, ajoutez votre CV et soyez visible auprès des familles.
                        </p>
                        <a href="{{ route('register.prestataire') }}" class="btn btn-outline-brand mt-auto">
                            Je m'inscris comme prestataire
                        </a>
                    </div>
                </div>

            </div>

            <p class="text-center mb-5">
                Déjà inscrit(e) ?
                <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Se connecter</a>
                &mdash;
                <a href="{{ route('prestataires.index') }}" class="browse-link">
                    ou parcourir les profils disponibles <i class="bi bi-arrow-right"></i>
                </a>
            </p>

        @else

            <div class="text-center mb-5">
                <a href="{{ route('prestataires.index') }}" class="btn btn-brand btn-lg">
                    <i class="bi bi-search me-1"></i> Voir les profils disponibles
                </a>
            </div>

        @endguest

        <div class="row mb-5">

            <div class="col-md-4 feature">
                <i class="bi bi-patch-check-fill d-block mb-2"></i>
                <h6 class="fw-bold">Profils vérifiés</h6>
                <p class="small text-muted mb-0">Chaque prestataire renseigne son expérience et son CV.</p>
            </div>

            <div class="col-md-4 feature">
                <i class="bi bi-geo-alt-fill d-block mb-2"></i>
                <h6 class="fw-bold">Près de chez vous</h6>
                <p class="small text-muted mb-0">Recherchez par ville et par quartier en quelques clics.</p>
            </div>

            <div class="col-md-4 feature">
                <i class="bi bi-chat-dots-fill d-block mb-2"></i>
                <h6 class="fw-bold">Contact direct</h6>
                <p class="small text-muted mb-0">Envoyez une demande et échangez directement avec la personne.</p>
            </div>

        </div>

    </div>

    <div class="site-footer">
        &copy; {{ date('Y') }} manounou.ci
    </div>

</body>

</html>
