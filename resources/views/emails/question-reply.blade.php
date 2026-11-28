@extends('emails.layout')

@section('title', 'Nueva respuesta')

@section('content')
            <h1>{{ $author }} ha respondido en {{ $project->name }}</h1>

            <p><strong>{{ $question }}</strong></p>

            <p class="tagline">"{{ \Illuminate\Support\Str::limit($body, 400) }}"</p>

            <a href="{{ $debateUrl }}" class="btn">Ver el debate</a>

            <hr class="divider">

            <p class="legal">
                Recibes este correo porque eres el dueño del proyecto. Desde el debate puedes dar la pregunta por
                resuelta o borrar respuestas.
            </p>
@endsection
