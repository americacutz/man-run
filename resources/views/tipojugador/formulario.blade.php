@extends('app.master')

@section('titulo')
Formulario de los tipos de jugador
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
                    <form action="{{action('TipojugadorController@save')}}" method="POST">
                        {{csrf_field()}}
                        <input type="hidden" name="idtipojugador" class="form-control" value="{{$tipojugador->idtipojugador}}">
                        <div class="form-group">
                            <label class="form-label" for="">Nombre del tipo de jugador</label>
                            <input type="text" v-model="nombre" name="nombre" class="form-control" value="{{$tipojugador->nombretipojugador}}">
                        </div>
                        <div v-if="bandera==1" class="alert alert-warning" role="alert">
                        @{{mensaje}}
                        </div>
                        <input type="submit" @click="validar_formulario($event)" class="btn btn-success" name="operacion" value="{{$operacion}}">
                        @if($operacion=='Editar')
                        <input type="submit" @click="confirmar_eliminar($event)" class="btn btn-danger" name="operacion" value="Eliminar">
                        @endif
                        <input type="submit" class="btn btn-warning" name="operacion" value="Cancelar">
                    </form>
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
                nombre:'{{$tipojugador->nombre}}'
                ,bandera:0
                ,mensaje:''
            }
            ,methods:{
                confirmar_eliminar:function(event){
                    if(!confirm("¿Realmente quieres eliminar este tipo de jugador?"))
                        event.preventDefault();
                }
                ,validar_formulario:function(event){
                    this.bandera=0;
                    this.mensaje='';

                    if(this.nombre==''){
                        this.bandera=1;
                        this.mensaje+=' El nombre del tipo de jugador no puede estar vacío.';
                    }

                    if(this.bandera==1){
                        event.preventDefault();
                    }
                }
            }
        });
    </script>
@endsection