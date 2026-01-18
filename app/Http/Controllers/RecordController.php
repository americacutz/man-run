<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use App\Model\Record;
use App\Model\Usuario;

class RecordController extends Controller{

	
	public function listado(){
		//$personales=Personal::all();
		$records=Record::join('usuario','usuario.idusuario','=','record.idusuario')
					->select(
						"record.idrecord"
						,"record.record"
						,"usuario.idusuario"
						,"usuario.user as nomusuario"
					)
		-> limit(1000)
		->get();
		$datos=array();
		$datos['lista']=$records;
		return view('record.listado')->with($datos);
	}

	public function formulario(Request $r){
		$datos=$r->all();
		if($r->isMethod('post')){
			$operacion='Agregar';
			$record=new Record();
		}
		else{
			$operacion='Editar';
			$record=Record::find($datos['idrecord']);
		}

		$usuarios=Usuario::all();

		$informacion=array();
		$informacion['operacion']=$operacion;
		$informacion['record']=$record;
		$informacion['usuarios']=$usuarios;
		return view('record.formulario')->with($informacion);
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
				$record=new Record();
				$record->record=$datos['record'];
				$record->foto=$nombre_archivo;
				$record->idusuario=$datos['idusuario'];
				$record->save();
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
				$record=Record::find($datos['idrecord']);
				if($nombre_archivo!=''){
					Storage::delete($record->foto);
				}
				$record->record=$datos['record'];
				if($nombre_archivo!='')
				$record->foto=$nombre_archivo;
				$record->idusuario=$datos['idusuario'];
				$record->save();
			break;

			case 'Eliminar':
				$record=Record::find($datos['idrecord']);
				$record->delete();
				Storage::delete($record->foto);
			break;
		}
		return $this->listado();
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