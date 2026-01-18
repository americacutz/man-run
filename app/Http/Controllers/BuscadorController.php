<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BuscadorController extends Controller{
	function index(Request $r){
		$context=$r->all();
		if($r->isMethod('post')){
			$registros=DB::table('usuario')
					->select(
						'usuario.idusuario'
						,'usuario.user'
						,'usuario.foto'
			)
				
				->get();

			$datos=array();
			$datos['registros']=$registros;
			$datos['criterio']=$context['criterio'];
		}
		else{
			$datos=array();
			$datos['registros']=array();
			$datos['criterio']='';
		}

		return view('buscador.index')->with ($datos);
	}
}