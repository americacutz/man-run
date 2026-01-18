<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Sistema de Jugadores</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font Awesome -->

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

  <link rel="stylesheet" href="{{asset('public/app/fontawesome-free/css/all.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{asset('public/app/ionicons.min.css')}}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('public/app/adminlte.min.css')}}">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  @yield('style')
</head>
<body class="hold-transition sidebar-mini" style="background-image: url('{{asset('public/app/img/rocoso.jpg')}}'); background-repeat: no-repeat; background-size: 250px 650px;">
<!-- Site wrapper -->
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-green navbar-dark " style="background-image: url('{{asset('public/app/img/rocoso.jpg')}}'); background-repeat: no-repeat; background-size: 250px 650px;">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars" ></i></a>
      </li>
    </ul>

    
    
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto" style="background-image: url('{{asset('public/app/img/rocoso.jpg')}}'); background-repeat: no-repeat; background-size: 250px 650px;">
      <!-- Messages Dropdown Menu -->
      
      <li>
        {{hoy('d-m-Y')}}
      </li>
      <li style="margin-left: 5px;">
        <a href="{{route('salir')}}">
          <i class="fas fa-sign-out-alt"></i>
          Cerrar sesión
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
 <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-image: url('{{asset('public/app/img/rocoso.jpg')}}'); background-repeat: no-repeat; background-size: 250px 650px;">
    <!-- Brand Logo -->
    <a href="http://localhost/game1/usuario/bienvenido" class="brand-link">
        <span class="brand-text font-weight-light">Sistema de Man Run</span>
        <div class="d-none d-md-flex col-md-4 col-lg-6">
            <img src="{{asset('public/app/img/uno.jpg')}}" style="width: 200px; height: 150px; margin: 0px; border-radius: 10px;">
        </div>
    </a>
</aside>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
   <section class="content-header" style="background-color: #bababa;">
 <!-- Agrega la clase bg-info para establecer un fondo de color azul -->
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>@yield('titulo')</h1>
      </div>
      <div class="col-sm-6">
       <ol class="breadcrumb float-sm-right">
  <li class="breadcrumb-item"><a href="http://localhost/game1/usuario/bienvenido" style="color: black;">Home</a></li>
  <li class="breadcrumb-item active" style="color: black;">Blank Page</li>
</ol>

      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>


    <!-- Main content -->
    <section class="content">
        @yield('contenido','Aquí va el contenido')
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b>Version</b> 3.0.5
    </div>
    <strong>Copyright &copy; 2014-2019 <a href="http://adminlte.io">AdminLTE.io</a>.</strong> All rights
    reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->


@yield('javasscripts')
<!-- jQuery -->
<script src="{{asset('public/app/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('public/app/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('public/app/adminlte.min.js')}}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{asset('public/app/demo.js')}}"></script>
<script src="{{asset('public/vue.js')}}"></script>
@yield('script')
</body>
</html>
