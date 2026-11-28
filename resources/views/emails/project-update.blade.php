<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualización del proyecto</title>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f1f8f3;
            margin: 0;
            padding: 0;
            color: #1e293b;
        }
        .wrapper {
            max-width: 560px;
            margin: 40px auto;
            padding: 0 16px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 36px 40px;
        }
        .brand {
            display: block;
            margin-bottom: 24px;
            font-size: 18px;
            font-weight: 600;
            color: #10301f;
            text-decoration: none;
        }
        .brand img {
            vertical-align: middle;
            margin-right: 8px;
        }
        .brand strong {
            font-weight: 800;
            color: #276e48;
        }
        .tagline {
            font-style: italic;
            color: #64748b;
        }
        .legal {
            margin: 0;
            font-size: 13px;
        }
        .legal a {
            color: #276e48;
        }
        h1 {
            font-size: 20px;
            font-weight: 600;
            margin: 0 0 12px;
            color: #0f172a;
        }
        p {
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
            margin: 0 0 24px;
        }
        .btn {
            display: inline-block;
            background-color: #276e48;
            background-image: linear-gradient(135deg, #2f8556, #1f583a);
            color: #ffffff !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 12px 24px;
            border-radius: 999px;
        }
        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 28px 0;
        }
        .footer {
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
            margin-top: 24px;
        }
        .footer a {
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('img/brand/genius-projects-mark.png') }}" width="32" height="32" alt="">Genius<strong>Projects</strong>
            </a>

            <h1>{{ $project->name }} ha sido actualizado</h1>

            <p>
                El proyecto <strong>{{ $project->name }}</strong> que sigues acaba de recibir una actualización.
                Entra para ver los últimos cambios.
            </p>

            @if($project->tagline)
            <p class="tagline">
                "{{ $project->tagline }}"
            </p>
            @endif

            <a href="{{ $projectUrl }}" class="btn">Ver el proyecto</a>

            <hr class="divider">

            <p class="legal">
                Recibes este email porque te suscribiste a las actualizaciones de este proyecto.
                Si ya no deseas recibir notificaciones,
                <a href="{{ $unsubscribeUrl }}">cancela tu suscripción aquí</a>.
            </p>
        </div>

        <div class="footer">
            <p>{{ config('app.name') }} · <a href="{{ url('/') }}">{{ parse_url(url('/'), PHP_URL_HOST) }}</a></p>
        </div>
    </div>
</body>
</html>
