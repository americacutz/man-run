<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\Categoria;

class CategoriaController extends Controller{

	
	public function listado(){
		$categorias=Categoria::all();
		$datos=array();
		$datos['lista']=$categorias;
		return view('categoria.listado')->with($datos);
	}

	public function formulario(Request $r){
		$datos=$r->all();
		if($r->isMethod('post')){
			$operacion='Agregar';
			$categoria=new Categoria();
		}
		else{
			$operacion='Editar';
			$categoria=Categoria::find($datos['idcategoria']);
		}
		$informacion=array();
		$informacion['operacion']=$operacion;
		$informacion['categoria']=$categoria;
		return view('categoria.formulario')->with($informacion);
	}

	public function save(Request $r){
		$datos=$r->all();
		switch ($datos['operacion']) {
			case 'Agregar':
				$datos=$r->all();
				$categoria=new Categoria();
				$categoria->nombre=$datos['nombre'];
				$categoria->clave=$datos['clave'];
				$categoria->save();
			break;

			case 'Editar':
				$categoria=Categoria::find($datos['idcategoria']);
				$categoria->nombre=$datos['nombre'];
				$categoria->clave=$datos['clave'];
				$categoria->save();
			break;

			case 'Eliminar':
				$categoria=Categoria::find($datos['idcategoria']);
				$categoria->delete();
			break;
		}
		return $this->listado();
	}
}