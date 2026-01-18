<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\BusinessLogic\BoEstado;
use App\Model\Record;
use App\Model\Usuario;
use App\Model\Estado;




class ApiController extends Controller
{
    protected function rules()
    {
        return [
            'idusuario' => 'required|integer',
            'json' => 'required|string',
        ];
    }

   function store(Request $request, BoEstado $boEstado)
    {
        $validatedData = $request->validate($this->rules());
        $boEstado->save($validatedData);
        //...
    }

   function update(Request $request, $id, BoEstado $boEstado)
    {
        $validatedData = $request->validate($this->rules());
        $boEstado->update($id, $validatedData);
        //...
    }
function save_estado(Request $r){
    $context = $r->all();

    // Crear nueva instancia del modelo Estado y asignar los valores
    $estado = new Estado();
    $estado->idusuario = $context['idusuario'];
    $estado->json = json_encode($context['json']);
    $estado->save();

    // Retornar una respuesta indicando el resultado de la operación
    return response()->json(['message' => 'Datos de partida guardados correctamente'], 200);
}
    function get_estado(Request $r)
{
    $context = $r->all();
    $idusuario = $context['idusuario'];

    if (!is_numeric($idusuario)) {
        return response()->json(['error' => 'El valor de idusuario debe ser un número entero.'], 400);
    }

    $bo = new BoEstado();
    $objeto = new \StdClass();
    $objeto->idusuario = (int) $idusuario;
    $estado = $bo->get($objeto);
    return response()->json($estado);
}


    function destroy_estado(Request $r)
    {
        $context=$r->all();
        $bo=new BoEstado();
        $objeto= new \StdClass();
        $objeto->idusuario=$context['idusuario'];
        $bo->destroy($objeto);
    }

   function save_Record(Request $request)
{
    $datos = $request->all();
    dd($datos); // add this line to inspect the contents of $datos

    $record = new Record();
    $record->idusuario = $datos['idusuario'];
    $record->record = $datos['record'];
    $record->save();

    $objeto = new \StdClass();
    $objeto->status = 'GUARDADO CORRECTO';
    return response()->json($objeto);
}

function get_Record(Request $request)
{
        $records=Record::join('usuario','usuario.idusuario','=','record.idusuario')
                    ->select(
                        //"record.idrecord"
                        "usuario.user as user"
                        ,"record.record"
                        //,"usuario.idusuario"
                    )
        -> orderby('record.record','desc')
        -> limit(15)
        ->get();
        $objeto = new \StdClass();
        $objeto = json_decode($records);
        echo '{"records":'.json_encode($records).'}';
}
}
