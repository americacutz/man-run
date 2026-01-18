@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Solicitudes de amistad pendientes</h1>

        <ul>
            @foreach ($requests as $request)
                <li>
                    {{ $request->name }}
                    <form action="{{ route('friend.accept') }}" method="POST">
                        @csrf
                        <input type="hidden" name="idusuario" value="{{ auth()->user()->id }}">
                        <input type="hidden" name="idamigo" value="{{ $request->id }}">
                        <button type="submit" class="btn btn-primary">Aceptar solicitud de amistad</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
@endsection
