@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Lista de amigos</h1>

        <ul>
            @foreach ($friends as $friend)
                <li>{{ $friend->name }}</li>
            @endforeach
        </ul>
    </div>
@endsection
