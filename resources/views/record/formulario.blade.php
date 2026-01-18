@extends('app.master')

@section('titulo')
Formulario de records
@endsection

@section('style')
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

    #carga{
        cursor: pointer;
    }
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
                <form enctype="multipart/form-data" action="{{action('RecordController@save')}}" method="POST">
                    {{csrf_field()}}
                    <input type="hidden" name="idrecord" class="form-control" value="{{$record->idrecord}}">
                    <div class="form-group">
                        <label class="form-label" for="">Record</label>
                        <input type="text" v-model="record" name="record" class="form-control" value="{{$record->record}}">
                    </div>

                    <input type="hidden" name="idjugador" class="form-control" value="{{$record->idjugador}}">
                    <div class="form-group">
                        <label class="form-label" for="">idusuario</label>
                        <input type="text" v-model="idusuario" name="idusuario" class="form-control" value="{{$record->idusuario}}">
                    </div>

                    </div>
                    <img :src="url" width="200"> <br/>
                        <input type="submit" @click="validar_formulario($event)" class="btn btn-success" name="operacion" value="{{$operacion}}">
                        @if($operacion=='Editar')
                        <input type="submit" @click="confirmar_eliminar($event)" class="btn btn-danger" name="operacion" value="Eliminar">
                        @endif
                        <input type="submit" class="btn btn-warning" name="operacion" value="Cancelar">
                </form>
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
                idrecord: '{{$record->idrecord}}'
                ,record: '{{$record->record}}'
                ,idjugador: '{{$record->idusuario}}'
                ,nombre_archivo:''
                ,clase: {
                    inactivo:true
                    ,conarchivo:false
                    ,leave:false
                    ,invalido: false
                }
                ,bandera:0
                ,mensaje:''
                ,usuarios:<?php echo json_encode($usuarios);?>
            }
            ,methods:{
                ,confirmar_eliminar:function(event){
                    if(!confirm("¿Realmente quieres eliminar esta sucursal?"))
                        event.preventDefault();
                }
                ,validar_formulario:function(event){
                    this.bandera=0;
                    this.mensaje='';

        
                    if(this.record==''){
                        this.bandera=1;
                        this.mensaje+=' La CURP no puede estar vacía.';
                    }
                    if(this.idusuario==''){
                        this.bandera=1;
                        this.mensaje+=' El ID de la sucursal no puede estar vacío.';
                    }

                    if(this.bandera==1){
                        event.preventDefault();
                    }
                }
            }
        });
    </script>
@endsection