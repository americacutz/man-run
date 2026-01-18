@extends('app.master')
@php use Illuminate\Support\Facades\Storage; @endphp
@section('titulo')
Perfil de Jugador
@endsection

@section('contenido')

<style>
.profile-username {
    color: white; /* Cambia #FF0000 al color que deseas usar /
}
</style>

<style>
.perfiles {
    color: black; / Cambia #00FF00 al color que deseas usar /
    / Otros estilos adicionales aquí si es necesario */
}
</style>

<section class="content"  >
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline" style= "background-image: url('{{asset('public/app/img/fondo.jpg')}}')"; >
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle"
                       src="{{ asset($usuario->foto) }}" style="width: 200px; height: 200px; margin: 0px;"
                       alt="User profile picture">
                </div>
                <div class="text-center"> 
                <br><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#cambiarFotoModal">
  Cambiar Foto de Perfil
</button></br>
</div>
<div class="modal fade" id="cambiarFotoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Cambiar Foto de Perfil</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="{{ route('perfil.foto') }}" method="POST" enctype="multipart/form-data">
           {{csrf_field()}}
          <div class="form-group">
            <label for="foto">Seleccionar nueva foto de perfil</label>
            <input type="file" class="form-control-file" id="foto" name="foto">
          </div>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
      </div>
    </div>
  </div>
</div>
                <h3 class="profile-username text-center">{{$usuario->user}}</h3>

                <p class="perfiles text-center">{{$usuario->email}}</p>

                <a href="http://localhost/game1/buscadorami" class="btn btn-primary btn-block"><b>Buscar amigo</b></a>
                 <a href="http://localhost/game1/solicitudes" class="btn btn-primary btn-block"><b>Solicitudes</b></a>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- About Me Box -->
            <!-- /.card -->
          </div>
          <!-- /.col -->
          <div class="col-md-9">
            <div class="card" >
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">Configuración</a></li>
                </ul>
              </div><!-- /.card-header -->

 
        

         <div class="container">
  <ul class="profile-header-tab nav nav-tabs nav-tabs-v2">
    @if(validar_permiso_rol(auth()->user()->idrol,'RECORD'))
      <li class="nav-item">
        <a href="{{action('RecordController@listado')}}" class="nav-link">
          <i class="bi bi-bullseye" style="color: red;"></i>
          <p>Records</p>
        </a>
      </li>
    @endif
    <li class="nav-item">
      <a href="http://localhost/game1/catalogo/perfilusuario/listado" class="nav-link">
        <i class="bi bi-award-fill" style="color: #ffbf00;"></i>
        <p>Record Top 5</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="http://localhost/game1/catalogo/amigo/listado" class="nav-link">
        <i class="bi bi-emoji-smile-fill" style="color: green;"></i>
        <p>Amigos</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="http://localhost/game1/pagos/ventanilla" class="nav-link">
        <i class="bi bi-cash-coin" style="color: orange;"></i>
        <p>Ventanilla</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="http://localhost/game1/tienda" class="nav-link">
        <i class="bi bi-bag-heart-fill" style="color: purple;"></i>
        <p>Tienda</p>
      </a>
    </li>
  </ul>
</div>
</div>
            
             <div class="tab-pane" id="settings">
                    <form class="form-horizontal">
                      <div class="form-group row">
                        <label for="inputName" class="col-sm-2 col-form-label">Nombre</label>
                        <div class="col-sm-10">
                          <input type="email" class="form-control" value="{{$usuario->user}}" id="inputName" placeholder="Nombre">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                          <input type="email" readonly class="form-control" value="{{$usuario->email}}" id="inputEmail" placeholder="Email">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-2 col-form-label">Password</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="inputName2" placeholder="Password">
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-danger">Submit</button>
                        </div>
                      </div>
                    </form>
                  </div>

          
                  <!-- /.tab-pane -->
                </div>

                <!-- /.tab-content -->
              </div><!-- /.card-body -->

            </div>
            <!-- /.nav-tabs-custom -->

          </div>
          <!-- /.col -->

        </div>
        <!-- /.row -->

      </div><!-- /.container-fluid -->
      
    </section>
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

