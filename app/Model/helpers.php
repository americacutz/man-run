<?php
use App\Model\Permiso;
use App\Model\RolxPermiso;
use App\Model\Jugador;
use App\Model\Record;
use App\Model\Usuario;



function dummy(){
	dd('Llegué al Helper');
}

function hoy($formato='Y-m-d H:i:s'){
	date_default_timezone_set("America/Merida");
	return date($formato);
}

function validar_permiso_rol($idrol,$permiso){
	$permiso_db=Permiso::where('clave',$permiso)->first();
	$rolxpermiso=RolxPermiso::where('idrol',$idrol)->where('idpermiso',$permiso_db->idpermiso)->first();

	if($rolxpermiso){
		return true;
	}
	else{
		return false;
	}
}

function dame_nombre_usuario($user){
	$nombre='Username';
	switch($user->idrol){
		case 1:
			$usuario=Usuario::where('idusuario',$user->idusuario)->first();
			$nombre=$usuario->nombre;
		break;
		case 2:
			$record=Record::where('idusuario',$user->idusuario)->first();
			$nombre=$record->nombre;
		break;
		case 3:
			$personal=Personal::where('idusuario',$user->idusuario)->first();
			$nombre=$personal->nombre;
		break;
		case 4:
			$jugador=Jugador::where('idusuario',$user->idusuario)->first();
			$nombre=$jugador->nombre;
		break;

		case 5:
			$usuario=Usuario::where('idusuario',$user->idusuario)->first();
			$nombre=$usuario->nombre;
		break;
	}

	return $nombre;
}