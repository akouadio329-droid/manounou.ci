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

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .guest-header {
            padding: 18px 0;
        }

        .guest-header a {
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.2rem;
        }

        .guest-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .guest-card {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            padding: 30px;
        }

        .guest-card-wide {
            max-width: 720px;
        }

    </style>

</head>

<body>

    <div class="guest-header">
        <div class="container">
            <a href="{{ url('/') }}">
                <i class="bi bi-house-heart-fill me-2"></i>manounou.ci
            </a>
        </div>
    </div>

    <div class="guest-content">
        <div {{ $attributes->merge(['class' => 'guest-card']) }}>
            {{ $slot }}
        </div>
    </div>

</body>

</html>
