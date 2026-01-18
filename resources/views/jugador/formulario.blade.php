@extends('app.master')

@section('titulo')
Formulario de jugadores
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

    #foto{
        display: none;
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
                <form enctype="multipart/form-data" action="{{action('JugadorController@save')}}" method="POST">
                    {{csrf_field()}}
                    <input type="hidden" name="idjugador" class="form-control" value="{{$jugador->idjugador}}">
                    <div class="form-group">
                        <label class="form-label" for="">Jugador</label>
                        <input type="text" v-model="nombre" name="nombre" class="form-control" value="{{$jugador->nombre}}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="">Tipo de Jugador</label>
                        <select v-model="idtipojugador" name="idtipojugador" id="" class="form-control">
                            <option v-for="tipo in tipos" :value="tipo.idtipojugador">@{{tipo.nombre}}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="file" id="foto" ref="foto" @change="cambiar" name="foto" class="form-control">
                        <div id="dropzone"
                            @dragover="dragover($event)"
                            @dragleave="dragleave($event)"
                            @drop="drop($event)"
                            :class="clase" 
                        >
                            Deposite aquí el archivo, o haga click <label class="form-label" id="carga" for="foto"><strong>aquí</strong></label>
                            <div v-show="nombre_archivo!=''">
                                <span>@{{nombre_archivo}}</span> <a @click="remove" href="#">Quitar</a>
                            </div>
                        </div>
                    </div>
                    <img :src="url" width="200"> <br/>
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
                nombre: '{{$jugador->nombre}}'
                ,idtipojugador: '{{$jugador->idtipojugador}}'
                ,tipos_permitidos:['image/png','image/jpeg']
                ,url:'{{URL::to("/")}}/'+'{{$jugador->foto}}'
                ,nombre_archivo:''
                ,clase: {
                    inactivo:true
                    ,conarchivo:false
                    ,leave:false
                    ,invalido: false
                }
                ,bandera:0
                ,mensaje:''
                ,tipos:<?php echo json_encode($tipos);?>
            }
            ,methods:{
                remove:function(){
                    this.$refs.foto.value='';
                    this.nombre_archivo='';
                    this.url='';
                }

                ,cambiar:function(){
                    ultimo=this.$refs.foto.files.length-1;
                    if(this.tipos_permitidos.indexOf(this.$refs.foto.files[ultimo].type)!=-1){
                        this.nombre_archivo=this.$refs.foto.files[ultimo].name;
                        this.url = URL.createObjectURL(this.$refs.foto.files[ultimo]);
                    }
                    else{
                        this.clase.leave=false;
                        this.clase.conarchivo=false;
                        this.clase.inactivo=false;
                        this.clase.invalido=true;
                    }
                }
                ,dragover:function(event){
                    event.preventDefault();
                    this.clase.leave=true;
                    this.clase.conarchivo=false;
                    this.clase.inactivo=false;
                    this.clase.invalido=false;
                }
                ,dragleave:function(event){
                    event.preventDefault();
                    this.clase.leave=false;
                    this.clase.conarchivo=false;
                    this.clase.inactivo=true;
                    this.clase.invalido=false;
                }
                ,drop:function(event){
                    event.preventDefault();
                    this.$refs.foto.files=event.dataTransfer.files;
                    this.clase.leave=false;
                    this.clase.conarchivo=true;
                    this.clase.inactivo=false;
                    this.clase.invalido=false;
                    this.cambiar();
                }
                ,confirmar_eliminar:function(event){
                    if(!confirm("¿Realmente quieres eliminar este jugador"))
                        event.preventDefault();
                }
                ,validar_formulario:function(event){
                    this.bandera=0;
                    this.mensaje='';

                    if(this.nombre==''){
                        this.bandera=1;
                        this.mensaje+=' El nombre no puede estar vacío.';
                    }
                    if(this.idtipojugador==''){
                        this.bandera=1;
                        this.mensaje+=' El ID del tipo de jugador no puede estar vacío.';
                    }

                    if(this.bandera==1){
                        event.preventDefault();
                    }
                }
            }

        });
    </script>
@endsection