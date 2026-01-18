<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, X-Auth-Token, Origin, Authorization');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/helper',function(){
   dd(dummy());
});

Route::group(['middlware' => 'auth'], function (){

   Route::get('/catalogo/permiso/listado','PermisoController@listado');
   Route::match(array('GET','POST'),'/catalogo/permiso/formulario','PermisoController@formulario');
   Route::post('/catalogo/permiso/save','PermisoController@save');

    Route::get('/catalogo/producto/listado','ProductoController@listado');
   Route::match(array('GET','POST'),'/catalogo/producto/formulario','ProductoController@formulario');
   Route::post('/catalogo/producto/save','ProductoController@save');

   Route::get('/catalogo/categoria/listado','CategoriaController@listado');
   Route::match(array('GET','POST'),'/catalogo/categoria/formulario','CategoriaController@formulario');
   Route::post('/catalogo/categoria/save','CategoriaController@save');
 
   Route::get('/catalogo/rol/listado','RolController@listado');
   Route::match(array('GET','POST'),'/catalogo/rol/formulario','RolController@formulario');
   Route::post('/catalogo/rol/save','RolController@save');

   Route::get('/catalogo/rol/permiso','RolPermisoController@formulario');
   Route::post('/catalogo/rol/permiso/save','RolPermisoController@save');

   Route::get('/home', 'UsuarioController@listado')->name('home');
   Route::get('/catalogo/usuario/listado','UsuarioController@listado');
   Route::match(array('GET','POST'),'/catalogo/Usuario/formulario','UsuarioController@formulario');
   Route::post('/catalogo/usuario/save','UsuarioController@save');

   Route::get('/catalogo/usuario/listado','UsuarioController@listado');
   Route::match(array('GET','POST'),'/catalogo/usuario/formulario','UsuarioController@formulario');
   Route::post('/catalogo/usuario/save','UsuarioController@save');

   Route::get('/catalogo/record/listado','RecordController@listado');
   Route::match(array('GET','POST'),'/catalogo/record/formulario','RecordController@formulario');
   Route::post('/catalogo/record/save','RecordController@save');

   Route::get('/catalogo/perfilusuario/listado','PerfilusuarioController@listado');
   Route::match(array('GET','POST'),'/catalogo/perfilusuario/formulario','PerfilusuarioController@formulario');
   Route::post('/catalogo/perfilusuario/save','PerfilusuarioController@save');

   Route::get('/catalogo/friendship/listado','FriendshipController@listado');
   Route::match(array('GET','POST'),'/catalogo/friendship/formulario','FriendshipController@formulario');
   Route::post('/catalogo/friendship/save','FriendshipController@save');

   Route::get('/perfil/cambiarFoto','PerfilController@cambiarFoto');
   Route::match(array('GET','POST'),'/catalogo/perfil/formulario','PerfilController@formulario');
   Route::post('/catalogo/perfil/save','PerfilController@save');


 

Route::get('catalogo/amigos/listado', 'AmigosController@listado');
Route::match(array('GET','POST'),'catalogo/amigos/formulario','AmigosController@formulario');
Route::post('catalogo/amigos/save', 'AmigosController@save');


Route::match(array('GET','POST'),'/pagos/ventanilla','PagoController@ventanilla');
Route::post('/pagos/procesar','PagoController@realizar_pago');

















  Route::match(array('GET','POST'),'/buscadorami', 'FriendshipController@buscador');
   
    // Enviar solicitud de amistad
   Route::match(array('GET','POST'),'/solicitud', 'FriendshipController@solicitud');
   Route::match(array('GET','POST'),'/aceptar', 'FriendshipController@aceptarsolicitud');

    // Mostrar lista de amigos
   Route::match(array('GET','POST'),'/solicitudes', 'FriendshipController@listado');
Route::match(array('GET','POST'),'/amigos','AmigoController@listado');

   Route::get('/catalogo/amigo/listado','AmigoController@listado');
   Route::match(array('GET','POST'),'/catalogo/amigo/formulario','AmigoController@formulario');
   Route::post('/catalogo/amigo/save','AmigoController@save');

   
  /*Route::post('/solicitudamistad', [SolicitudAmistadController::class, 'store'])->name('solicitudamistad.store');
Route::patch('/solicitudamistad/{solicitud}/aceptar', [SolicitudAmistadController::class, 'aceptar'])->name('solicitudes-amistad.aceptar');
Route::patch('/solicitudamistad/{solicitud}/rechazar', [SolicitudAmistadController::class, 'rechazar'])->name('solicitudamistad.rechazar')*/ 

   /*Route::get('/catalogo/friend/formulario', [FriendController::class, 'index'])->name('friends.index');
   Route::get('/create', [FriendController::class, 'create'])->name('friends.create');
   Route::post('/catalogo/friend/formulario', [FriendController::class, 'store'])->name('friends.store');
   Route::get('/{friend}/edit', [FriendController::class, 'edit'])->name*/

   Route::get('/catalogo/tipojugador/listado','TipoJugadorController@listado');
   Route::match(array('GET','POST'),'/catalogo/tipojugador/formulario','TipojugadorController@formulario');
   Route::post('/catalogo/tipojugador/save','TipojugadorController@save');

   Route::get('/sinpermiso',function(){
      dd('No tiene permiso');
   });

   Route::get('/cerrar_sesion',function(){
      auth()->logout();
      return redirect('/');
   })->name('salir');

   Route::match(array('GET','POST'),'/buscador','BuscadorController@index');

});

Route::get('/home', 'HomeController@index')->name('home');

   Route::get('/fotos/{nombre_foto}','JugadorController@mostrarfoto');
   //Route::get('/fotos/uploadimage','RegisterController@uploadimage');

   //Route::post('/upload-image', 'RegisterController@uploadImage')->name('user.upload.image');

  //Route::post('/cambiar-foto', 'PerfilController@cambiarFoto')->name('cambiar-foto');



   



  

   //Route::get('/perfil', 'PerfilController@cambiarFoto')->name('perfil.index');


   Route::get('/perfil', 'PerfilController@mostrarPerfil')->name('perfil');


   Route::post('/perfil', 'PerfilController@cambiarFoto')->name('perfil.foto');

    


  
  
   

   Route::get('/dbup/personal','DbUpController@personal');
   Route::get('/dbup/servicio','DbUpController@servicio');
   Route::get('/dbup/jugador','DbUpController@jugador');
   Route::get('/dbup/servicio_fecha','DbUpController@servicio_fechas');
   Route::get('/dbup/servicio_bo','DbUpController@servicio_bo');

   Route::get('/template_demo', function(){
      return view('app.master');
   });

   //Auth::routes();
   Route::get('/usuario/registro','Auth\RegisterController@formulario_registro');
   Route::post('/usuario/registro/save','Auth\RegisterController@register');
   
   Route::get('/registrate',function(){
      return view('auth.registro_jugador');
   });

   Route::get('/usuario/bienvenido','UsuarioController@perfil');

   Route::get('/manage','Auth\LoginController@showLoginForm')->name('login');
   Route::get('/','Auth\LoginController@showLoginForm');
   Route::post('login','Auth\LoginController@login');

   Route::match(array('GET','POST'),'/test_vue','DemoController@prueba_vue');
   Route::get('/prueba_axios','DemoController@prueba_asincrona');

   Route::get('/prueba_bo','DemoController@prueba_bo');
   Route::get('/dbup/sala', 'DbUpController@Sala');
   
   Route::get('/dbup/record', 'DbUpController@Record'); 
   Route::get('/dbup/amigo', 'DbUpController@Amigo'); 

Route::get('/tienda', 'ProductoController@productos');