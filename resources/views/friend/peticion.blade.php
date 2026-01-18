@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Solicitudes de amistad pendientes</div>

                    <h2>Solicitudes de amistad ({{ $count }})</h2>

                    <div class="card-body">
                        @if (!is_null($peticiones_recibidas) && count($peticiones_recibidas) > 0)
    <h2>Solicitudes de amistad ({{ $count }})</h2>
    <ul>
        @foreach ($peticiones_recibidas as $solicitud)
            <li>
                {{ $solicitud->amigo->nombre }} te ha enviado una solicitud de amistad.
                <form action="{{ route('friend.aceptarsolicitudamistad') }}" method="POST">
                    @csrf
                    <input type="hidden" name="idusuario" value="{{ $solicitud->amigo->id }}">
                    <input type="hidden" name="idamigo" value="{{ $solicitud->usuario->id }}">
                    <button type="submit" class="btn btn-primary">Aceptar solicitud</button>
                </form>
            </li>
        @endforeach
    </ul>
@else
    <p>No tienes solicitudes de amistad recibidas.</p>
@endif

@endsection
