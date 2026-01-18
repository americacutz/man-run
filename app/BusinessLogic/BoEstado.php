<?php

namespace App\BusinessLogic;

use App\Model\Estado;

class BoEstado {

     function save($objeto) {
         $estado = Estado::where('idusuario', $objeto->idusuario)->first();
       if(!$estado){
       	//no existe
       	$estado = new Estado();
       }

       $estado->idusuario=$objeto->idusuario;
       //valores defaulrt
       if(!isset($objeto->json['vida'])){
       		$objeto->json['vida']='1';
       }

        $estado->json = json_encode($objeto->json);
        $estado->save();
    }

     function get($objeto) {
    $estado = Estado::where('idusuario', $objeto->idusuario)->first();
    $resultado=new \StdClass();
    $resultado->idusuario=$objeto->idusuario;
    
    if ($estado) {
        $resultado->json=json_encode($estado->json);
    } else {
        $resultado->json = null;
    }

    return $resultado;
}


     function destroy($objeto) {
        $estado=Estado::where('idusuario', $objeto->idusuario)->delete();

    }
    function record($objeto){
    	$record=Record::where('idusuario', $objeto->idusuario)->first();
    	if (!$record) {
    		//no existe
    		$record= new Record();

    	}
    	$record->json=json_encode($objeto->record);
    	$record->save();
    }
}
