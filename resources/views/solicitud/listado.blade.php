     @extends('app.master')

     @section('titulo')
     
     @endsection

     @section('style')
      <style type="text/css">
       
      </style>
      @endsection

     @section('contenido')

     <div class="row">
    <div class="col-md-12">
      
     </div>
    </div>

    <div id="app" class="row">
      <div class="col-md-12 col-xs-12 col-sm-12">
        <table class="table table-bordered table-hover">
          
            <tr>
              <th>Usuario</th>
              <th> </th>
             
            </tr>

            <tr v-for="elemento in solicitudes">
              <td>@{{elemento.usuario}}</td>
               
             <td>
              <form action="{{action('FriendshipController@aceptarsolicitud')}}" method="GET">
              <input type="hidden" :value="elemento.idusuario" name="usuario">
              <input type="hidden" :value="elemento.idamigo" name="amigos">
                <button name="estado" :value="1" class="btn btn-block">Aceptar</button>
                <button name="estado" :value="3"class="btn btn-block">Eliminar</button>
              </form>
              </td>
              

          </tr>
          
        </table>
        
      </div>  
    </div>
  @endsection

  @section('script')
  <script>
   new Vue({
      el:'#app',
      data:{
        
        solicitudes:<?php echo json_encode($solicitudes);?>
       
      }
      ,methods:{}
  });
  </script>
  @endsection
