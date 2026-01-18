<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\Usuario;
use App\Model\User;
use App\Model\Amigo;


class AmigoController extends Controller{
  
  public function listado(){
        
        $user=auth()->user();

        $registros=DB::select(
            " select
            u1.idusuario
            ,u2.idusuario as idamigo
            ,u1.user as usuario
            ,u2.user as amigos
        
            from usuario as u1
            join solicitudes on solicitudes.idusuario = u1.idusuario
            join usuario as u2 on u2.idusuario = solicitudes.idamigo
            
            "
        );
        $datos = array();
        $datos['registros']=$registros;
        return view('amigo.listado')->with($datos);
    }
    public function aceptarsolicitud(Request $r){
        $context = $r->all();
        $consulta=DB::select(
            'select
            idusuario
            ,idamigos
            ,status
            from solicitud
            where idusuario= '.$context['usuario'].' and idamigo = '.$context['amigo'].''
        );
        //dd($consulta);
    
        // dd($context);
        if(($context['status'])==1){
            $consulta=DB::update(
                "UPDATE solicitud SET
                status = 1
                WHERE idusuario = ".$context['usuario']." AND idamigo = ".$context['amigo']." LIMIT 1;"
            );
            $user= new Amigos();
            $user->idusuario=$context['usuario'];
            $user->idamigos=$context['amigo'];
            // dd($user);
            $user->save();

            $amigos= new Amigos();
            $amigos->idusuario=$context['amigo'];
            $amigos->idamigos=$context['usuario'];
            // dd($user);
            $amigos->save();

       }
        else{
            $consulta=Solicitud::select(
                'idusuario'
                ,'idamigo'
                ,'status'
            )
            ->whereRaw("idusuario = ".$context['usuario']." and idamigo = ".$context['amigo']."")
            ->delete();
            
        }
        return $this->listado();
    }
    public function formulario(Request $r){

          $datos=$r->all();

          if($r->isMethod('post')){
          $context=$r->all();
            //dd('vamos a agregar');  
          $operacion='Agregar';
          $amigos=new Amigos();
          
          }

          else{
            //dd('vamos a editar');
            $operacion='Editar';
            $amigos=Amigos::find($datos['idamigo']);
          }
            
          $usuario=Usuario::all();

          $informacion=array();
          $informacion['operacion']=$operacion;
          $informacion['amigo']=$amigos;
          $informacion['usuario']=$usuario;
          

          return view('amigos.formulario')->with($informacion);
          
    }

          public function save(Request $r){
            $datos=$r->all();
          switch ($datos['operacion']) {
            case 'Agregar':
                 $amigos=new Amigos();
                 $amigos->idusuario2=$datos['idusuario2'];
                 $amigos->idusuario=$datos['idusuario'];
                 $amigos->save();
            break;
            case 'Editar':
             $amigos=Amigos::find($datos['idamigo']);
                 $amigos->idusuario2=$datos['idusuario2'];
                 $amigos->idusuario=$datos['idusuario'];
                 $amigos->save();
            
            break;
            case 'Eliminar':
            $amigos=Amigos::find($datos['idamigo']);
            $amigos->delete();
            break;
          }
          return $this->listado($r);
        }

}