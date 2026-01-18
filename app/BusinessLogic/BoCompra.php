<?php 
namespace App\BusinessLogic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use App\Model\Categoria;
use App\Model\Producto;
use App\Model\Pedido;
use App\Model\Usuario;
use App\Model\Compra;

class BoCompra{

  function pagar_compra($objeto){
    $resultado= new \StdClass();
    $compra=Compra::find($objeto->id);
    if ($compra->status==0) {
      $compra->status=1;
      $compra->save();
      $resultado->status='OK';

    }
    else{
      $resultado->status='Error';
    }
    return $resultado;
  }

  function valida_compra($objeto){
    $bandera=true;
    $compras=Compra::where('idproducto', $objeto->idproducto)

           ->whereRaw("idproducto = 9")
           ->get();
           if(count($compras)!=0){
            $bandera=false;
           } 
       return $bandera;
  }



	function agregar_compra($objeto){
		$resultado=new \StdClass();

         if(!isset($objeto->total)){
          $objeto->total='100';
        }

        if (!isset($objeto->fecha)){
        $objeto->fecha=date('Y-m-d H:i:s');
        }

        if(!isset($objeto->idusuario)){
            $tipo=Usuario::find($objeto->idusuario);
          $objeto->idusuario=$tipo->idusuario;
        }
        if(!isset($objeto->idproducto)){
            $tip=Producto::find($objeto->idproducto);
          $objeto->idproducto=$tip->idproducto;
        }
       
        

        $bandera=$this->valida_compra($objeto);

        

        if($bandera){
        //registro de la informacion si la validacion se cumple

        $resultado->status='OK';
        $resultado->mensaje='Compra realizada';

        $compras=new Compra();
        $compras->total=$objeto->total;
        $compras->fecha=$objeto->fecha;
        $compras->idusuario=$objeto->idusuario;
        $compras->idproducto=$objeto->idproducto;
        $compras->save();
        $resultado->compras=$compras;
        }
        else{ 
      $resultado->status='Error';
      $resultado='Ya rezalizo esta compra';
        }
        //3.crear la informacion
		return $resultado; 
	}

  function obten_compra($objeto){

      $consulta=Compra::join('usuario','usuario.idusuario','=','compra.idusuario')
    ->join('producto','producto.idproducto','=','compra.idproducto')
    ->select(
       "compra.id"
       ,"compra.total"
       ,"compra.formapago"
       ,\DB::Raw("DATE_FORMAT(fecha, '%Y-%m-%d') as fecha")
       ,\DB::Raw("usuario.user as user")
       ,\DB::Raw("usuario.email as email")
       ,\DB::Raw("producto.precio as precio")
       ,\DB::Raw("producto.nombre as nombre")
       
    );
  if(isset($objeto->fecha)){
       $consulta->whereRaw("DATE_FORMAT(fecha,'%Y-%m-%d')='".$objeto->fecha."'");

  }

  if(isset($objeto->id)){
    $consulta->where("compra.id",$objeto->id);
  }

    return $consulta->get();

 }

}