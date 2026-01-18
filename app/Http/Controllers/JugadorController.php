<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use App\Model\Jugador;
use App\Model\Tipojugador;
use App\Model\Usuario;


class JugadorController extends Controller{

	
	public function listado(){
		//$socios=Socio::all();
		$jugadores=Jugador::join('tipojugador','tipojugador.idtipojugador','=','jugador.idtipojugador')
						->join('usuario','usuario.idusuario','=','jugador.idjugador')
					->select(
						"jugador.idjugador"
						,"jugador.nombre"
						,"jugador.foto"
						,"usuario.nombre"
					)
					->get();
		$datos=array();
		$datos['lista']=$jugadores;
		return view('jugador.listado')->with($datos);
	}

	public function formulario(Request $r){
		$datos=$r->all();
		if($r->isMethod('post')){
			$operacion='Agregar';
			$jugador=new Jugador();
		}
		else{
			$operacion='Editar';
			$jugador=Jugador::find($datos['idjugador']);
		}

		$tipos=Tipojugador::all();

		$informacion=array();
		$informacion['operacion']=$operacion;
		$informacion['jugador']=$jugador;
		$informacion['tipos']=$tipos;
		return view('jugador.formulario')->with($informacion);
	}

	public function save(Request $r){
		$datos=$r->all();
		switch ($datos['operacion']) {
			case 'Agregar':
				if($r->hasFile('foto')){
					$archivo=$r->file('foto');
					$nombre='foto-'.time().'.'.$archivo->getClientOriginalExtension();
					$nombre_archivo=$archivo->storeAs('fotos',$nombre);
				}
				else{
					$nombre_archivo='';
				}
				$jugador=new Jugador();
				$jugador->nombre=$datos['nombre'];
				$jugador->foto=$nombre_archivo;
				$jugador->save();
			break;

			case 'Editar':
				if($r->hasFile('foto')){
					$archivo=$r->file('foto');
					$nombre='foto-'.time().'.'.$archivo->getClientOriginalExtension();
					$nombre_archivo=$archivo->storeAs('fotos',$nombre);
				}
				else{
					$nombre_archivo='';
				}
				$jugador=Jugador::find($datos['idjugador']);
				if($nombre_archivo!=''){
					Storage::delete($jugador->foto);
				}
				$jugador->nombre=$datos['nombre'];
				if($nombre_archivo!='')
				$jugador->foto=$nombre_archivo;
				$jugador->save();
			break;

			case 'Eliminar':
				$jugador=Jugador::find($datos['idjugador']);
				$jugador->delete();
				Storage::delete($jugador->foto);
			break;
		}
		return $this->listado();
	}

	public function mostrarfoto($nombre_foto){
		$path = storage_path('app/fotos/'.$nombre_foto);

		if (!File::exists($path)){
			abort(404);
		}
		$file = File::get($path);
		$type = File::mimeType($path);
		$response = Response::make($file, 200);
		$response->header("Content-Type", $type);
		return $response;	
	}	
	
}