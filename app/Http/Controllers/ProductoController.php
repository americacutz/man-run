<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use App\Model\Producto;
use App\Model\Categoria;


class ProductoController extends Controller{

	
	public function listado(){
		//$socios=Socio::all();
		$productos=Producto::join('categoria','categoria.idcategoria','=','producto.idcategoria')
					->select(
						"producto.idproducto"
						,"producto.nombre"
						,"producto.precio"
						,"producto.clave"
						,"producto.foto"
						,"categoria.idcategoria"
						,"categoria.nombre as nomcategoria"
					)
					->get();
		$datos=array();
		$datos['lista']=$productos;
		return view('producto.listado')->with($datos);
	}

	public function formulario(Request $r){
		$datos=$r->all();
		if($r->isMethod('post')){
			$operacion='Agregar';
			$producto=new Producto();
		}
		else{
			$operacion='Editar';
			$producto=Producto::find($datos['idproducto']);
		}

		$categorias=Categoria::all();

		$informacion=array();
		$informacion['operacion']=$operacion;
		$informacion['producto']=$producto;
		$informacion['categorias']=$categorias;
		return view('producto.formulario')->with($informacion);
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
				$producto=new Producto();
				$producto->nombre=$datos['nombre'];
				$producto->precio=$datos['precio'];
				$producto->foto=$nombre_archivo;
				$producto->idcategoria=$datos['idcategoria'];
				$producto->save();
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
				$producto=Producto::find($datos['idproducto']);
				if($nombre_archivo!=''){
					Storage::delete($producto->foto);
				}
				$producto->nombre=$datos['nombre'];
				$producto->precio=$datos['precio'];
				if($nombre_archivo!='')
				$producto->foto=$nombre_archivo;
				$producto->idcategoria=$datos['idcategoria'];
				$producto->save();
			break;

			case 'Eliminar':
				$producto=Producto::find($datos['idproducto']);
				$producto->delete();
				Storage::delete($producto->foto);
			break;
		}
		return $this->listado();
	}

	public function productos(){
        $user=auth()->user();

        $productos=DB::select(
        "select
         producto.idproducto
        ,producto.nombre
        ,producto.precio
        ,producto.foto
        from producto"
        );
        $datos = array();
        $datos['productos']=$productos;
        return view('tienda.listado')->with($datos);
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