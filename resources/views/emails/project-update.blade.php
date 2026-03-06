<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualización del proyecto</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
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
            border-radius: 16px;
            padding: 36px 40px;
        }
        .badge {
            display: inline-block;
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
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
            background-color: #0f172a;
            color: #ffffff !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 12px 24px;
            border-radius: 10px;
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
            <span class="badge">Project Show</span>

            <h1>{{ $project->name }} ha sido actualizado</h1>

            <p>
                El proyecto <strong>{{ $project->name }}</strong> que sigues acaba de recibir una actualización.
                Entra para ver los últimos cambios.
            </p>

            @if($project->tagline)
            <p style="font-style: italic; color: #64748b;">
                "{{ $project->tagline }}"
            </p>
            @endif

            <a href="{{ $projectUrl }}" class="btn">Ver el proyecto</a>

            <hr class="divider">

            <p style="margin: 0; font-size: 13px;">
                Recibes este email porque te suscribiste a las actualizaciones de este proyecto.
                Si ya no deseas recibir notificaciones,
                <a href="{{ $unsubscribeUrl }}" style="color: #475569;">cancela tu suscripción aquí</a>.
            </p>
        </div>

        <div class="footer">
            <p>Project Show · <a href="{{ url('/') }}">projshow.com</a></p>
        </div>
    </div>
</body>
</html>
