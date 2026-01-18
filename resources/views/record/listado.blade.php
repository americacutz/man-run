@extends('app.master')

@section('titulo')
Catálogo de records
@endsection

@section('contenido')
    <div class="card bg-image"> <!-- Agrega la clase "bg-image" para definir el fondo de imagen -->
        <div class="card-header">
            <h3 class="card-title" style="color: white; font-size: 22px">Listado</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fas fa-minus"></i></button>
                <button type="button" class="btn btn-tool" data-card-widget="remove" data-toggle="tooltip" title="Remove">
                    <i class="fas fa-times"></i></button>
            </div>
        </div>
        <div id="app" class="row">
            <div class="col-md-12 col-xs-12 col-sm-12">
                <table class="table" style="margin: 0 auto;">
                    <tr>
                        <th class="text-center" style="color: orange; font-size: 18px; font-weight: bold; font-style: italic; font-family: Arial;">Usuario</th> <!-- Cambia el color del texto a rojo, establece el tamaño de fuente, el peso de la fuente a negrita y el tipo de letra a cursiva -->
                        <th class="text-center" style="color: orange; font-size: 18px; font-weight: bold; font-style: italic; font-family: Arial;">Record</th> <!-- Cambia el color del texto a azul, establece el tamaño de fuente, el peso de la fuente a negrita y el tipo de letra a cursiva -->
                    </tr>
                    <tr v-for="elemento in registros">
                        <td class="text-center"><a :href="url_editar+'?idrecord='+elemento.idrecord" style="color: #FFFFFF; font-size: 20px; font-weight: bold; font-style: italic; font-family: Arial;">@{{elemento.nomusuario}}</a></td>
                        <!-- Cambia el color del texto a blanco, establece el tamaño de fuente, el peso de la fuente a negrita y el tipo de letra a cursiva -->
                        <td class="text-center" style="color: #FFFFFF; font-size: 18px; font-weight: bold; font-style: italic; font-family: Cambria;">@{{elemento.record}}</td>
                        <!-- Cambia el color del texto a blanco, establece el tamaño de fuente, el peso de la fuente a negrita y el tipo de letra a cursiva -->
                        <td>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <!-- /.card-body -->
    <div class="card-footer">
        Footer
    </div>
    <!-- /.card-footer-->
@endsection

@section('script')
    <script>
        new Vue({
            el:'#app',
            data:{
                registros:<?php echo json_encode($lista);?>
                ,url_editar:'{{action("RecordController@formulario")}}'
            }
            ,methods:{}
        });
    </script>
@endsection

@section('style')
    <style>
        .bg-image {
            background-image: url('{{asset('public/app/img/bosquenoche.jpg')}}'); 
            background-size: 1250px 600px;
            background-position: center;  
            background-repeat: no-repeat; /* evitar que se repita la imagen */
        }
    </style>
@endsection