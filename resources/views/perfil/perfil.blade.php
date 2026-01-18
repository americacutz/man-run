@extends('app.master')

@section('titulo')
Cambiar foto de perfil
@endsection

@section('contenido')    <style>
        
         #dropzone{
        border-radius: 5px;
        padding: 40px;
        border-width: 2px;
        border-style: dashed;
    }

    .inactivo{
        background-color: #BBDEFB;
        border-color: #1565C0;
    }

    .conarchivo{
        background-color: #C8E6C9;
        border-color: #2E7032;
    }

    .leave{
        background-color: #FFF5C4;
       border-color: #F8A325;
    }

    .invalido{
        background-color: #FFCDD2;
        border-color: #C62828;
    }

    #foto{
        display: none;
    }

    #carga{
        cursor: pointer;
    </style>
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Mi perfil</div>
                <div class="card-body">
                    <img src="{{ asset($usuario->foto) }}" alt="Foto de perfil">
                   <h1>{{ $usuario->name }}</h1>
                    <h2> foto cambiada con exito</h2>

                </div>
            </div>
        </div>
    </div>
</div>
 <!-- Scripts personalizados -->
    <script>
        // Agregar scripts personalizados aquí
    </script>
@endsection