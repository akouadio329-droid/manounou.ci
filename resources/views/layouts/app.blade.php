<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'manounou.ci') }}</title>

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

        .app-header {
            padding: 0;
        }

        .page-header {
            background: #fff;
            border-bottom: 1px solid #E1E7EF;
            padding: 20px 0;
            margin-bottom: 25px;
        }

    </style>

</head>

<body>

    <nav class="navbar navbar-expand-md app-header">
        <div class="container">

            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-house-heart-fill me-2"></i>manounou.ci
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMain">

                <ul class="navbar-nav ms-auto align-items-md-center">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('prestataires.index') }}">
                            Rechercher
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            Mon tableau de bord
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.edit') }}">
                            {{ auth()->user()->name }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light ms-md-2 mt-2 mt-md-0">
                                Déconnexion
                            </button>
                        </form>
                    </li>

                </ul>

            </div>

        </div>
    </nav>

    @isset($header)
        <div class="page-header">
            <div class="container">
                {{ $header }}
            </div>
        </div>
    @endisset

    <main class="container pb-5">
        {{ $slot }}
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
