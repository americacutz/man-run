@extends('app.master')

@section('titulo')
Tienda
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
                <form action="{{action('ProductoController@formulario')}}" method="POST">
                    {{csrf_field()}}
                    <button class="btn btn-success">Agregar</button>
                </form>
            </div>
        </div>
        <div id="app" class="row">
            <div class="col-md-12 col-xs-12 col-sm-12">
                <table class="table">
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Categoria</th>
                        <th>Foto</th>
                    </tr>
                    <tr v-for="elemento in registros">
                        <td><a :href="url_editar+'?idproducto='+elemento.idproducto">@{{elemento.nombre}}</a></td>
                        <td>@{{elemento.precio}}</td>
                        <td>@{{elemento.nomcategoria}}</td>
                        <td>
                        <img :src="'{{URL::to('/')}}/'+elemento.foto" width="200">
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
    </div>
@endsection

@section('script')
    <script>
        new Vue({
            el:'#app',
            data:{
                registros:<?php echo json_encode($lista);?>
                ,url_editar:'{{action("ProductoController@formulario")}}'
            }
            ,methods:{}
        });
    </script>
@endsection