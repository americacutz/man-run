@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Buscar amigos</h1>

        <form action="{{ route('friend.search') }}" method="GET">
            <div class="form-group">
                <label for="search">Buscar amigos por nombre</label>
                <input type="text" class="form-control" id="search" name="search">
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>

        <h2>Resultados de la búsqueda</h2>
        <ul>
    @foreach ($amigos as $amigo)
        <li>
            {{ $amigo->nombre }}
            <form action="{{ route('friend.request') }}" method="POST">
                 {{csrf_field()}}
   
    <input type="hidden" name="idusuario" value="{{ auth()->user()->id }}">
    <input type="hidden" name="idamigo" value="{{ $amigo->id }}">
    <button type="submit" class="btn btn-primary">Enviar solicitud de amistad</button>
</form>
        </li>
    @endforeach
</ul>
    </div>
@endsection
