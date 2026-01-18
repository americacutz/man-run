<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\Solicitudes;
use App\Model\Amigos;
use Illuminate\Validation\Rules\Exists;


class FriendshipController extends Controller{
    
    public function listado(){
        $user=auth()->user();

        $solicitudes=DB::select(
            " select
            u1.idusuario
            ,u2.idusuario as idamigo
            ,u1.user as usuario
            ,u2.user as amigos
            ,solicitudes.estado
            from usuario as u1
            join solicitudes on solicitudes.idusuario = u1.idusuario
            join usuario as u2 on u2.idusuario = solicitudes.idamigo
             where u2.idusuario = ".$user['idusuario']." and solicitudes.estado = 0
            "
        );
        $datos = array();
        $datos['solicitudes']=$solicitudes;
        return view('solicitud.listado')->with($datos);
    }
    public function aceptarsolicitud(Request $r){
        $context = $r->all();
        $consulta=DB::select(
            'select
            idusuario
            ,idamigo
            ,estado
            from solicitudes
            where idusuario= '.$context['usuario'].' and idamigo = '.$context['amigos'].''
        );
       
        if(($context['estado'])==1){
            $consulta=DB::update(
                "UPDATE solicitudes SET
                estado = 1
                WHERE idusuario = ".$context['usuario']." AND idamigo = ".$context['amigos']." LIMIT 1;"
            );
            $user= new Amigos();
            $user->idusuario=$context['usuario'];
            $user->idamigo=$context['amigos'];
            $user->save();

            $amigo= new Amigos();
            $amigo->idusuario=$context['amigos'];
            $amigo->idamigo=$context['usuario'];
            $amigo->save();

          
        }
        else{
            $consulta=Solicitudes::select(
                'idusuario'
                ,'idamigo'
                ,'estado'
            )
            ->whereRaw("idusuario = ".$context['usuario']." and idamigo = ".$context['amigos']."")
            ->delete();
            
        }
        return $this->listado();
    }

    public function buscador(Request $r){
        
        $context=$r->all();
        if($r->isMethod('post')){
            $registros=DB::table('usuario')
          ->select(
           'idusuario'
           ,'usuario.user'
          )
           ->whereRaw("usuario.user like '%".$context['criterio']."%'")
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
        
        return view('buscadorami.index')->with($datos);
    }

    public function solicitud(Request $r){
        $context=$r->all();
        $user=auth()->user();

        // dd($context);
        $verificacion = \DB::table('solicitudes')
        ->select()
        ->whereRaw("idusuario = ".$user['idusuario']." and idamigo = ".$context['idamigo']."")
        ->first();

        if(isset($verificacion)){
            dd('Ya existe una solicitud');
            //return view('amigosx.index');
            $r['criterio']='';
            return $this->buscador($r);
        }
        else{
            $solicitud = new Solicitudes();
            $solicitud->idusuario= $user['idusuario'];
            $solicitud->idamigo = $context['idamigo'];
            $solicitud->estado = 0 ;
            $solicitud->save();
            $r['criterio']='';
            return $this->buscador($r);

        }

    }
    
    

}



?>