@extends('app.master')

@section('titulo')
Catálogo de roles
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

            <div class="row">
            <div class="col-md-12">
                <form action="{{action('RolController@formulario')}}" method="POST">
                    {{csrf_field()}}
                    <button class="btn btn-success">Agregar</button>
                </form>
            </div>
        </div>
        <div id="app" class="row">
            <div class="col-md-12 col-xs-12 col-sm-12">
                <table class="table">
                    <tr>
                        <th>Nombre del rol</th>
                        <th>&nbsp;</th>
                    </tr>
                    <tr v-for="elemento in lista">
                        <td><a :href="url_editar+'?idrol='+elemento.idrol">@{{elemento.nomrol}}</a></td>
                        <td><a :href="url_permisos+'?idrol='+elemento.idrol">Permisos</a></td>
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
                lista:<?php echo json_encode($lista);?>
                ,url_editar:'{{action("RolController@formulario")}}'
                ,url_permisos:'{{action("RolPermisoController@formulario")}}'
            }
            ,methods:{}
        });
    </script>
@endsection