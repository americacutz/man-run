@extends('app.master')

@section('titulo')
Formulario de jugadores
@endsection

@section('style')
    <!-- Estilos personalizados -->
    <style>
        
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
@endsection

@section('contenido')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Formulario</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fas fa-minus"></i></button>
                <button type="button" class="btn btn-tool" data-card-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fas fa-times"></i></button>
            </div>
        </div>
        <div class="card-body">

            <div class="container">
                <div id="app" class="row">
              <form action="{{ route('perfil.foto') }}" style=" width: 200px; height: 200px; margin: 0px;">   method="POST" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="form-group">
                        <label for="foto">Foto de perfil:</label>
                        <input type="file" name="foto" id="foto" class="form-control-file">
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar foto de perfil</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts personalizados -->
    <script>
        // Agregar scripts personalizados aquí
    </script>
@endsection
