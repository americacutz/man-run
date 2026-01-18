@extends('app.master')

@section('titulo')
Buscador
@endsection

@section('contenido')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="{{action('BuscadorController@index')}}" method="POST">
                    {{csrf_field()}}
                    <div class="form-group">
                        <label>Buscar</label>
                        <input type="text" name="criterio" value="{{$criterio}}" placeholder="Buscar 'Nombre de jugador', 'Nombre de Usuario' o 'Email'" class="form-control"></input>
                    </div>
                    <button class="btn btn-success">Buscar</button>
                </form>
            </div>
        </div>
        <div id="app" class="row">
            <div v-if="registros.length!=0" class="col-md-12 col-xs-12 col-sm-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Búsqueda rápida</h3>
                    </div>
            

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Resultados de búsqueda</h2>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                <i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="remove" data-toggle="tooltip" title="Remove">
                <i class="fas fa-times"></i></button>
        </div>
    </div>
<div class="card-body">



            <div v-if="registros.length!=0" class="col-md-12 col-xs-12 col-sm-12">
                <table class="table">
                    <tr>
                        <th>Nombre del usuario</th>
                        <th>Tipo del jugador</th>                      
                    </tr>
                    <tr v-for="elemento in registros_final">
                        <td>@{{elemento.user}}</td>
                        <td>@{{elemento.tipojugador}}</td>
                    </tr>
                </table>
            </div>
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
                ,filtro_tipo:'Todos'
                ,tipos:[]
            }
            ,methods:{
                borrar:function(){
                    this.registros_final.splice(0,this.registros_final.length);
                }
                ,filtrar:function(){
                    this.borrar();
                    for(i=0;i<this.registros.length;i++){
                        bandera=false;
                        if(this.filtro_tipo=='Todos')
                            bandera=true;
                        else{
                            if(this.filtro_tipo==this.registros[i].tipojugador)
                                bandera=true;
                        }
                        if(bandera){
                            this.registros_final.push(this.registros[i]);
                        }
                    }
                }
            }

            ,computed:{
                registros_final:function(){
                    lista=[];
                    self=this;
                    lista=this.registros.filter(function(item){
                        bandera_tipo=false;
                        if(self.filtro_tipo=='Todos')
                            bandera_tipo=true;
                        else{
                            if(self.filtro_tipo==item.tipojugador)
                                bandera_tipo=true;
                        }

                        return bandera_tipo;
                    })
                    return lista;
                }
            }

            ,created(){
                this.tipos.push('Todos');
                for(i=0;i<this.registros.length;i++){
                    if(this.tipos.indexOf(this.registros[i].tipojugador)==-1){
                        this.tipos.push(this.registros[i].tipojugador);
                    }
                }
            }
        });
    </script>
@endsection