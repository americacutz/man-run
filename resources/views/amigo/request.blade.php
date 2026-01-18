@extends('layouts.app')

@section('content')
    <h2>Solicitudes de amistad</h2>

    <ul>
        @foreach ($peticion as $solicitud)
            <li>
                {{ $solicitud->usuario->nombre }} quiere ser tu amigo.
                <form action="{{ route('amigo.aceptarsolicitudamistad') }}" method="POST">
                    @csrf
                    <input type="hidden" name="idusuario" value="{{ $solicitud->usuario->id }}">
                    <input type="hidden" name="idamigo" value="{{ $solicitud->amigo->id }}">
                    <button type="submit" class="btn btn-primary">Aceptar solicitud</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection
