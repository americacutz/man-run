<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use App\Model\Perfilusuario;
use App\Model\Record;
use App\Model\Usuario;




class PerfilusuarioController extends Controller{

	
	/*public function listado(){
		//$socios=Socio::all();
		$perfilusuarios=Perfilusuario::join('jugador','jugador.idjugador','=','perfilusuario.idjugador')
					->join('record','record.idjugador','=','perfilusuario.idrecord')
					->select(
						"perfilusuario.idperfil"
						,"jugador.idjugador"
						,"jugador.nombre as nomjugador"
						,"record.idjugador"
						,"record.record as record"
					)
		->orderby('record.record','desc')
		->Limit(5)
		->get();
		$datos=array();
		$datos['lista']=$perfilusuarios;
		return view('perfilusuario.listado')->with($datos);
	}*/

	public function listado(){
		//$personales=Personal::all();
		$records=Record::join('usuario','usuario.idusuario','=','record.idusuario')
					->select(
						"record.idrecord"
						,"record.record"
						,"usuario.idusuario"
						,"usuario.user as nomusuario"
					)
		-> orderby('record.record','desc')
		-> limit(5)
		->get();
		$datos=array();
		$datos['lista']=$records;
		return view('perfilusuario.listado')->with($datos);
	}



	public function formulario(Request $r){
		$datos=$r->all();
		if($r->isMethod('post')){
			$operacion='Agregar';
			$perfilusuario=new Perfilusuario();
		}
		else{
			$operacion='Editar';
			$perfilusuario=Perfilusuario::find($datos['idperfil']);
		}

		$perfilusuarios=Perfilusuario::all();

		$informacion=array();
		$informacion['operacion']=$operacion;
		$informacion['usuarios']=$usuarios;
		$informacion['record']=$record;
		return view('perfilusuario.formulario')->with($informacion);
	}

	public function save(Request $r){
		$datos=$r->all();
		switch ($datos['operacion']) {
			case 'Agregar':
				$perfilusuario=new Perfilusuario();
				$perfilusuario->idrecord=$datos['idrecord'];
				$perfilusuario->idusuario=$datos['idusuario'];
				$perfilusuario->save();
			break;

			case 'Editar':
				$perfilusuario=Perfilusuario::find($datos['idperfil']);
				$perfilusuario->idrecord=$datos['idrecord'];
				$perfilusuario->idusuario=$datos['idusuario'];
				$perfilusuario->save();
			break;

			case 'Eliminar':
				$perfilusuario=Perfilusuario::find($datos['idperfil']);
				$perfilusuario->idrecord=$datos['idrecord'];
				$perfilusuario->idusuario=$datos['idusuario'];
				$perfilusuario->delete();
			break;
		}
		return $this->listado();
	}

	function perfil(){
		$usuario=auth()->user();
		$perfilusuario=Perfilusuario::where('idusuario',$usuario->idusuario)->first();
		$record=Record::join('usuario','usuario.idusuario','=','record.idusuario');
			select(
			"record.idrecord"
			,"usuario.idusuario"
			,"usuario.nombre as nombre"
			,"record"
		)
		-> orderby('record.record','desc')
		-> limit(5)
		->get();




		$informacion=array();
		$informacion['lista']=$record;
		$informacion['perfil_usuario']=$perfilusuario;
		$informacion['usuario']=$jugador;
		$informacion['record']=Records::where('idusuario',$perfilusuario->idusuario)->get();	
		return view('auth.profile')->with($informacion);
	}
}