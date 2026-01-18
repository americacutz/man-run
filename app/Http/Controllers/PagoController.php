<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use App\Model\Producto;
use App\Model\Categoria;
use App\BusinessLogic\BoCompra;
use App\Model\Usuario;
use App\Pagos\StripeProcessor;

class PagoController extends Controller{

	function ventanilla(Request $r){
        $datos_vista=array();
		if ($r->isMethod('post')){
			$context=$r->all();
            $bocom= new BoCompra();
            $data=new \StdClass();
            $data->id=$context['id'];
            $datos_vista['compra']=$bocom->obten_compra($data)[0];



		}
		return view('pagos.ventanilla')->with($datos_vista);
	}

	public function realizar_pago(Request $r){
     //////mas tarde
		 $context=$r->all();
         $bocom= new BoCompra();
            $data=new \StdClass();
            $data->id=$context['id'];
            $compra=$bocom->obten_compra($data)[0];

		$stripe= new StripeProcessor();
		$objeto_pago=new \StdClass();

		$objeto_pago->amount=$compra->total*100;
		$objeto_pago->currency_code='MXN';
		$objeto_pago->producto=$compra->nomprod;
		$objeto_pago->email=$compra->email;
		$objeto_pago->token=$context['token_pago'];
		$objeto_pago->item_number=$context['id'];

		$stripeResponse=$stripe->enviar_datos_pago($objeto_pago);
         if ($stripeResponse->status=='OK') {
         	$objeto_status= new \StdClass();
         	$objeto_status->id=$context['id'];
         	$res_status=$bocom->pagar_compra($objeto_status);
         }
		return response()->json($stripeResponse);

	}
}