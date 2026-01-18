<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\Rol;
use App\Model\Permiso;
use App\Model\RolxPermiso;

class RolPermisoController extends Controller{

	function formulario(Request $r){
		$datos=$r->all();
		$info=array();
		$permisos=Permiso::all();
		$asignadas=RolxPermiso::where('idrol',$datos['idrol'])->get();
		$rol=Rol::find($datos['idrol']);

		for($i=0;$i<count($permisos);$i++){
			$bandera=false;
			foreach($asignadas as $elemento){
				if($elemento->idpermiso==$permisos[$i]->idpermiso){
					$bandera=true;
				}
			}

			$permisos[$i]->asignada=$bandera;

		}

		$info['permisos']=$permisos;
		$info['rol']=$rol;
		return view('rolpermiso.formulario')->with($info);
	}

	function save(Request $r){
		$datos=$r->all();
		RolxPermiso::where('idrol',$datos['idrol'])->delete();

		if(isset($datos['idpermiso'])){
			foreach($datos['idpermiso'] as $permiso){
			$rolxper=new RolxPermiso();
			$rolxper->idpermiso=$permiso;
			$rolxper->idrol=$datos['idrol'];
			$rolxper->save();
		}
		}
		return $this->formulario($r);
	}
}