<?php

namespace App\Http\Controllers\Auth;

use App\Model\Usuario;
use App\Model\Jugador;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;


class RegisterController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */


    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */



    public function __construct()
    {
        $this->middleware('guest');
    }



    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */

    public function showRegistrationForm()
    {
        $rutaImagen = Auth::user()->foto;
        return view('auth.register', compact('rutaImagen'));
    }


    protected function validator(array $data)
{
    return Validator::make($data, [
        'idrol' => 'required|int',
        "user" => "required",
        'email' => 'required|string|email|max:255',
        'password' => 'required|string|min:6',
        'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);
}

     
  

         protected function create(array $data)
{
    $path = $this->uploadImage($data['foto']);

    return Usuario::create([
        'idrol' => $data['idrol'],
        'user' => $data['user'],
        'email' => $data['email'],
        'password' => bcrypt($data['password']),
        'foto' => $path,
    ]);
}


   protected function uploadImage($foto)
{
    // Generar un nombre de archivo único para la imagen
    $fileName = time() . '_' . $foto->getClientOriginalName();

    // Mover la imagen al directorio de almacenamiento y obtener la ruta
   $path = $foto->storeAs('fotos', $fileName);


    // Devolver la ruta del archivo generado
    return $path;
}
    
    function formulario_registro(){
        return view('auth.register');
    }
    
        

}
