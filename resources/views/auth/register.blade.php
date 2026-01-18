@extends('app.master2')

@section('titulo')
@endsection

@section('contenido')
    <section class="vh-100 gradient-custom">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <body style="background-image: url('{{asset('public/app/img/nocturno.jpg')}}'); background-size: cover; background-repeat: no-repeat;">
          <div class="card-body p-5 text-center">

            <div class="mb-md-5 mt-md-4 pb-5">
   <h2 class="fw-bold mb-2 text-uppercase" style="color: #FFFFFF;">Registro de Usuarios</h2>
    <form action="{{action('Auth\RegisterController@register')}}" method="POST" enctype="multipart/form-data">
        {{csrf_field()}}
        <input type="hidden" name="idusuario" value="">

        <div class="form-group">
           <label class="form-label" for="" style="color:  #FFFFFF;">Nombre</label>
            <input type="user" v-model="user" name="user" class="form-control" placeholder="Nombre">
        </div>

        <div class="form-group">
            <label class="form-label" for="" style="color:  #FFFFFF;">Email</label>
            <input type="text" v-model="email" name="email" class="form-control"  placeholder="Email">
        </div>

        <div class="form-group">
            <label class="form-label" for="" style="color:  #FFFFFF;" >Password</label>
            <input type="password" v-model="password" name="password" class="form-control"  placeholder="Password">
        </div>

        <div class="form-group">
            <label class="form-label" for="" style="color:  #FFFFFF;">foto</label>
            <input type="file" name="foto" id="foto" accept="image/*">
        </div>

        <div class="form-group">
            <label class="form-label" for=""style="color:  #FFFFFF;">Rol</label>
            <select name="idrol" id="" class="form-control">
                <option value="1">Jugador</option>
            </select>
        </div>

        <input style="background-color:blue; color:white;" type="submit" class="btn btn-primary btn-block mb-4" type="submit" class="btn btn-success" name="operacion" value="Registrar">
        <a style="background-color:teal; color:white;" type="submit" class="btn btn-primary btn-block mb-4"class="btn btn-warning" href="http://localhost/game1/">Regresar al inicio</a> 
    </form>
</div>
   
          </div>
        </div>
      </div>
    </div>
  </div>

</section>
@endsection
