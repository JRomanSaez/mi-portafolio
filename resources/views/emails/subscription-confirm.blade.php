@extends('emails.layout')

@section('title', 'Confirma tu suscripción')

@section('content')
            <h1>Confirma que quieres seguir {{ $project->name }}</h1>

            <p>
                Alguien (esperamos que tú) ha pedido recibir por correo las novedades del proyecto
                <strong>{{ $project->name }}</strong>. Pulsa el botón para confirmarlo.
            </p>

            <a href="{{ $confirmUrl }}" class="btn">Confirmar suscripción</a>

            <hr class="divider">

            <p class="legal">
                Si no lo has pedido tú, ignora este correo: no recibirás nada más y la solicitud caduca en
                {{ \App\Models\ProjectSubscriber::UNCONFIRMED_TTL_DAYS }} días.
            </p>
@endsection
