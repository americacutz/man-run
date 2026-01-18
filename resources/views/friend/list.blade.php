@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Lista de amigos</h1>

        <ul>
            @foreach ($amigos as $friend)
                <li>{{ $friend->nombre }}</li>
            @endforeach
        </ul>
    </div>
@endsection
