<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>AdminLTE 3 | Log in</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('public/app/fontawesome-free/css/all.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{asset('public/app/ionicons.min.css')}}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{asset('public/app/icheck-bootstrap.min')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('public/app/adminlte.min.css')}}">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body style="background-image:url('{{asset('public/app/img/paisaje.jpg')}}'); background-position:center; background-size:cover; -webkit-font-smoothing: antialiased; font: normal 14px Roboto,arial,sans-serif; font-family: 'Dancing Script', cursive!important;">

    <div class="container" style="height: 100vh; display: flex; justify-content: center; align-items: center;">
        <div class="col-md-4 text-center">
            <div class="form-login" style="background-color: rgba(0,0,0,0.55); padding-top: 10px; padding-bottom: 20px; padding-left: 20px; padding-right: 20px; border-radius: 15px; border-color:#d2d2d2; border-width: 5px; color:white; box-shadow:0 1px 0 #cfcfcf;">
                <h1 class="text-white" style="margin-top: 0;">Bienvenido a ManRun</h1>
                <h4 style="margin-top: 0;">Iniciar sesión</h4>

                @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        {{$errors->first()}}
                    </div>
                @endif

                <form action="{{action('Auth\LoginController@login')}}" method="post">
                    {{csrf_field()}}

                    <input type="email" class="form-control" name="email" placeholder="Email" style="background:transparent!important; color:white!important; font-size: 18px!important;">
                    <input type="password" class="form-control" name="password" placeholder="Password" style="background:transparent!important; color:white!important; font-size: 18px!important;">
                    <div class="d-grid">
                        <button style="background-color:navy; border-color: navy; margin-top: 10px;" type="submit" class="btn btn-primary btn-block">Iniciar sesión</button>
                    </div>
                </form>

              <p class="mb-0">
       <a href="http://localhost/game1/usuario/registro" class="text-center" style="color: white; font-size: 18px;">Crear Nueva Cuenta</a>
      </p>
            </div>
        </div>
    </div>
</body>
</html>
