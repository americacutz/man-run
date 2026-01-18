<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Model\Usuario;
use App\Model\Amigo;

class UsuarioController extends Controller{

	
	public function listado(){
		$usuarios=Usuario::all();
		$datos=array();
		$datos['lista']=$usuarios;
		return view('user.listado')->with($datos);
	}

	public function formulario(Request $r){
		$datos=$r->all();
		if($r->isMethod('post')){
			$operacion='Agregar';
			$usuario=new Usuario();
		}
		else{
			$operacion='Editar';
			$usuario=Usuario::find($datos['idusuario']);
		}
		$informacion=array();
		$informacion['operacion']=$operacion;
		$informacion['usuario']=$user;
		return view('usuario.formulario')->with($informacion);
	}

	public function save(Request $r){
		$datos=$r->all();
		switch ($datos['operacion']) {
			case 'Agregar':
				$datos=$r->all();
				$usuario=new Usuario();
				$usuario->nombre=$datos['nombre'];
				$usuario->email=$datos['email'];
				$usuario->password=$datos['password'];
				$usuario->idrol=$datos['idrol'];
				$usuario->save();
			break;

			case 'Editar':
				$usuario=Usuario::find($datos['idusuario']);
				$usuario->nombre=$datos['nombre'];
				$usuario->email=$datos['email'];
				$usuario->password=$datos['password'];
				$usuario->idrol=$datos['idrol'];
				$usuario->save();
			break;

			case 'Eliminar':
				$usuario=Usuario::find($datos['idusuario']);
				$usuario->delete();
			break;
		}
		return $this->listado();
	}

	function perfil(){
	$usuario = auth()->user();
	if (!$usuario) {
		return redirect()->route('login')->with('message', 'Debes iniciar sesión para acceder a esta página.');
	}

	$amigos = Amigo::where('idusuario', $usuario->idusuario)->get();
	if (!$amigos) {
		return redirect()->back()->with('message', 'Error al obtener los amigos.');
	}

	$informacion = [		'usuario' => $usuario,		'amigos' => $amigos,	];

	return view('auth.profile')->with($informacion);
}

}