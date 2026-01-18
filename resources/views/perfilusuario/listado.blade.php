@extends('app.master')

@section('titulo')
Records Top 5
@endsection

@section('contenido')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Listado</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fas fa-minus"></i></button>
                <button type="button" class="btn btn-tool" data-card-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fas fa-times"></i></button>
            </div>
        </div>
        <div class="card-body">

        <div id="app" class="row">
            <div class="col-md-12 col-xs-12 col-sm-12">
                <table class="table">
                    <tr>
                        <th>Usuario</th>
                        <th>Record</th>
                    </tr>
                    <tr v-for="elemento in registros">
                        <td><a :href="url_editar+'?idperfil='+elemento.idperfil">@{{elemento.nomusuario}}</a></td>
                        <td>@{{elemento.record}}</td>
                    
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
    </div>
@endsection

@section('script')
    <script>
        new Vue({
            el:'#app',
            data:{
                registros:<?php echo json_encode($lista);?>
                ,url_editar:'{{action("PerfilusuarioController@formulario")}}'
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