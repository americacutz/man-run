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
      <form action="{{action('FriendshipController@buscador')}}" method="POST">
        {{csrf_field()}}
        <div class="form-group">
          <label><a>Busca un amigo</a></label>
          <input type="text" name="criterio" value="{{$criterio}}" placeholder="" class="form-control"></input>
        </div>
        <p></p>
        <button class="btn btn-block"><a>Buscar</a></button>
      </form>
     </div>
    </div> 
    <div id="app" class="row">
      
      <div  class="col-md-12 col-xs-12 col-sm-12">
        <h1>Resultados de tu búsqueda</h1>
        <table class="table table-bordered table-hover">
          
            <tr>
              <th>Id</th>
              <th>Usuario</th>
              <th></th>  
            </tr>
            <tr v-for="elemento in registros">
              <td><a>@{{elemento.idusuario}}</a></td>
              <td>@{{elemento.user}}</td>
               <td><form action="{{action('FriendshipController@solicitud')}}" method="POST">
                {{csrf_field()}}
                <button name="idamigo" :value="elemento.idusuario" class="btn btn-block">Agregar</button></form></td>
          </tr>
          
        </table>
        
      </div>  
    </div>
    
  </div>

  @endsection

  @section('script')
  <script>
   new Vue({
      el:'#app',
      data:{
        
        registros:<?php echo json_encode($registros);?>
     
      }
      ,methods:{
        
          
        }
       
      
     
  });
   
  </script>
@endsection