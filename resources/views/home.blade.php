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

    @include('partials.pwa-head')

    <style>

        .site-header {
            padding: 18px 0;
        }

        .site-header a.brand {
            color: var(--brand-pink);
            text-decoration: none;
            font-weight: 800;
            font-size: 1.2rem;
            display: inline-flex;
            align-items: center;
            background: rgba(255,255,255,.92);
            padding: 8px 16px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.12);
        }

        body {
            overflow-x: hidden;
        }

        .hero-band {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse 900px 500px at 15% -10%, rgba(255,255,255,.14), transparent 60%),
                #C026D3;
        }

        .hero-band .site-header {
            background: transparent;
            box-shadow: none;
            animation: none;
        }

        .hero-wrap {
            position: relative;
            overflow: hidden;
            min-height: 240px;
            display: flex;
            align-items: center;
        }

        .hero {
            position: relative;
            z-index: 1;
            padding: 26px 0 20px;
        }

        .hero h1 {
            font-weight: 800;
            font-size: 2.4rem;
            color: #fff;
            text-shadow: 0 2px 16px rgba(0,0,0,.3);
        }

        .hero p {
            font-size: 1.1rem;
            color: rgba(255,255,255,.95);
            max-width: 620px;
            text-shadow: 0 1px 8px rgba(0,0,0,.2);
        }

        .hero-trust {
            animation: fadeInUp .6s ease .35s both;
            font-size: .85rem;
        }

        .hero-trust span {
            white-space: nowrap;
            color: #fff;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 999px;
            padding: 6px 14px;
        }

        .hero-trust i {
            margin-right: 5px;
            color: #fff;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero h1 {
            animation: fadeInUp .6s ease both;
        }

        .hero p {
            animation: fadeInUp .6s ease .15s both;
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 1.8rem;
            }

            .hero p {
                font-size: 1rem;
            }
        }

        .choice-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
            height: 100%;
            padding: 10px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .col-md-5 {
            animation: fadeInUp .6s ease .25s both;
        }

        .col-md-5:nth-of-type(2) {
            animation-delay: .35s;
        }

        .choice-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(236, 72, 153, .16);
        }

        .choice-card i {
            font-size: 2.2rem;
        }


        .feature {
            text-align: center;
            padding: 20px;
        }

        .feature i {
            font-size: 1.8rem;
        }

        .feature.feature-green i {
            color: var(--brand-green);
        }

        .feature.feature-pink i {
            color: var(--brand-pink);
        }

        .feature.feature-amber i {
            color: var(--brand-amber);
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

    <div class="hero-band">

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
                    <a href="{{ route('register') }}" class="btn btn-brand btn-sm fw-bold">
                        S'inscrire
                    </a>
                @endauth

            </div>

        </div>
    </div>

    <div class="hero-wrap">

        <div class="blob" style="width: 320px; height: 320px; top: -140px; left: -100px; background: #fff; opacity: .12; animation-duration: 9s;"></div>
        <div class="blob" style="width: 260px; height: 260px; bottom: -120px; right: -80px; background: #fff; opacity: .10; animation-duration: 11s; animation-delay: -3s;"></div>

        <div class="container">
            <div class="hero text-center">
                <h1>Trouvez une nounou ou une aide-ménagère de confiance</h1>
                <p class="mt-3 mx-auto">
                    Une plateforme simple pour mettre en relation les familles avec des nounous
                    et des servantes disponibles près de chez elles.
                </p>

                <div class="hero-trust d-flex flex-wrap justify-content-center gap-4 mt-4">
                    <span><i class="bi bi-patch-check-fill" style="color: #4ADE80;"></i>Profils vérifiés</span>
                    <span><i class="bi bi-geo-alt-fill" style="color: #FDE047;"></i>Partout en Côte d'Ivoire</span>
                    <span><i class="bi bi-chat-dots-fill"></i>Contact direct, sans intermédiaire</span>
                </div>
            </div>
        </div>

    </div>

    </div>

    <div class="container">

        @guest

            <div class="row g-4 justify-content-center mb-4">

                <div class="col-md-5">
                    <div class="card choice-card text-center p-4">
                        <svg width="150" height="130" viewBox="0 0 220 180" class="mb-3 mx-auto">
                            <circle cx="110" cy="95" r="85" fill="var(--brand-pink-soft)" />
                            <polygon points="110,38 158,76 62,76" fill="var(--brand-pink)" />
                            <rect x="74" y="76" width="72" height="56" fill="#ffffff" stroke="var(--brand-pink)" stroke-width="4" />
                            <rect x="97" y="99" width="26" height="33" fill="var(--brand-pink)" />
                            <path d="M110 60 c-3,-4 -9,-2 -9,3 c0,5 9,9 9,9 c0,0 9,-4 9,-9 c0,-5 -6,-7 -9,-3 z" fill="#ffffff" />
                            <ellipse cx="76" cy="153" rx="20" ry="24" fill="var(--brand-green)" />
                            <circle cx="76" cy="119" r="14" fill="#A9724A" />
                            <ellipse cx="146" cy="159" rx="15" ry="18" fill="var(--brand-pink)" />
                            <circle cx="146" cy="134" r="11" fill="#C68642" />
                        </svg>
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
                        <svg width="150" height="130" viewBox="0 0 220 180" class="mb-3 mx-auto">
                            <circle cx="110" cy="95" r="85" fill="var(--brand-pink-soft)" />
                            <ellipse cx="110" cy="140" rx="36" ry="42" fill="var(--brand-green)" />
                            <rect x="84" y="122" width="52" height="48" rx="12" fill="#ffffff" opacity=".85" />
                            <circle cx="110" cy="88" r="21" fill="#A9724A" />
                            <path d="M89 118 c6,-9 20,-9 21,2 c1,10 -21,20 -21,20 c0,0 -22,-10 -21,-20 c1,-11 15,-11 21,-2 z" fill="var(--brand-pink)" />
                        </svg>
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
            </p>

        @elseif(auth()->user()->estClient())

            <div class="text-center mb-5">
                <a href="{{ route('prestataires.index') }}" class="btn btn-brand btn-lg">
                    <i class="bi bi-search me-1"></i> Voir les profils disponibles
                </a>
            </div>

        @else

            <div class="text-center mb-5">
                <a href="{{ route('dashboard') }}" class="btn btn-brand btn-lg">
                    <i class="bi bi-speedometer2 me-1"></i> Aller à mon tableau de bord
                </a>
            </div>

        @endguest

        <div class="row mb-5">

            <div class="col-md-4 feature feature-green">
                <i class="bi bi-patch-check-fill d-block mb-2"></i>
                <h6 class="fw-bold">Profils vérifiés</h6>
                <p class="small text-muted mb-0">Chaque prestataire renseigne son expérience et son CV.</p>
            </div>

            <div class="col-md-4 feature feature-pink">
                <i class="bi bi-geo-alt-fill d-block mb-2"></i>
                <h6 class="fw-bold">Près de chez vous</h6>
                <p class="small text-muted mb-0">Recherchez par ville et par quartier en quelques clics.</p>
            </div>

            <div class="col-md-4 feature feature-amber">
                <i class="bi bi-chat-dots-fill d-block mb-2"></i>
                <h6 class="fw-bold">Contact direct</h6>
                <p class="small text-muted mb-0">Envoyez une demande et échangez directement avec la personne.</p>
            </div>

        </div>

    </div>

    <div class="site-footer">
        &copy; {{ date('Y') }} manounou.ci
    </div>

    @include('partials.legal-footer')

    @include('partials.pwa-script')

</body>

</html>
