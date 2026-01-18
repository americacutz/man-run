<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\Tipojugador;

class TipojugadorController extends Controller{

	
	public function listado(){
		$tiposjugadores=Tipojugador::all();
		$datos=array();
		$datos['lista']=$tiposjugadores;
		return view('Tipojugador.listado')->with($datos);
	}

	public function formulario(Request $r){
		$datos=$r->all();
		if($r->isMethod('post')){
			$operacion='Agregar';
			$tipojugador=new Tipojugador();
		}
		else{
			$operacion='Editar';
			$tipojugador=Tipojugador::find($datos['idtipojugador']);
		}
		$informacion=array();
		$informacion['operacion']=$operacion;
		$informacion['tipojugador']=$tipojugador;
		return view('tipojugador.formulario')->with($informacion);
	}

	public function save(Request $r){
		$datos=$r->all();
		switch ($datos['operacion']) {
			case 'Agregar':
				$datos=$r->all();
				$tipojugador=new Tipojugador();
				$tipojugador->nombre=$datos['nombre'];
				$tipojugador->save();
			break;

			case 'Editar':
				$tipojugador=Tipojugador::find($datos['idtipojugador']);
				$tipojugador->nombre=$datos['nombre'];
				$tipojugador->save();
			break;

			case 'Eliminar':
				$tipojugador=Tipojugador::find($datos['idtipojugador']);
				$tipojugador->delete();
			break;
		}
		return $this->listado();
	}
}