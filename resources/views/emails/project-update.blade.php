@extends('emails.layout')

@section('title', 'Actualización del proyecto')

@section('content')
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
@endsection
