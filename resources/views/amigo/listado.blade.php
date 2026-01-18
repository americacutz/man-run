@extends('app.master')

@section('titulo')
Amigos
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
                        <th>ID USUARIO</th>
                        <th>ID AMIGO</th>
                        <th>USUARIO</th>
                        <th>AMIGO</th>
                    </tr>
                    <tr v-for="elemento in registros">
                        <td>@{{elemento.idusuario}}</td>
                        <td>@{{elemento.idamigo}}</td>
                        <td>@{{elemento.usuario}}</td>
                        <td>@{{elemento.amigos}}</td>
                                                   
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
                registros:<?php echo json_encode($registros);?>
                
            }
            ,methods:{}
        });
    </script>
@endsection