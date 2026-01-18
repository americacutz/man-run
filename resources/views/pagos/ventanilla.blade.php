@extends('app.master')

@section('titulo')

@endsection

@section('contenido')

<div class="card">
	<div class="card-body">
		<form name="frm" action="{{action('PagoController@ventanilla')}}" method="POST">
			{{csrf_field()}}

			<div class="form-group">

				<label for="">Numero de compra</label>
				<input type="text" class="form-control" value="" name="id">

				
			</div>
			<button class="btn btn-success" type="sumbit">Buscar Compra</button>
		</form>
		@if(isset($compra))
         <form action="">
         	<div class="form-group row">
         		<div class="col-md-3">
	         		<label for="">Usuario</label>
	         		<input type="text" class="form-control" readonly value="{{$compra->user}}">         			
         		</div>
         		<div class="col-md-3">
	         		<label for="">Producto</label>
	         		<input type="text" class="form-control" readonly value="{{$compra->nombre}}">         			
         		</div>
         		<div class="col-md-3">
	         		<label for="">Email</label>
	         		<input type="text" class="form-control" readonly value="{{$compra->email}}">         			
         		</div>
         		<div class="col-md-3">
	         		<label for="">Fecha</label>
	         		<input type="text" class="form-control" readonly value="{{$compra->fecha}}">         			
         		</div>
         	</div>
            <div class="row">
                <h3>Precio: ${{$compra->p_producto}}</h3>
            </div>
         	<div class="row">
         		<h3>total: ${{$compra->total}}</h3>
         	</div>
         </form>
         <div id="app"></div>
		@endif
	</div>
	
</div>

@endsection

@section('javasscripts')
   @if(isset($compra))
    <script src="https://js.stripe.com/v2/"></script>
    <script type="text/javascript">
    	var llave_publica='pk_test_51MrmCrKetiQrwB3GGLNhjtahB9SRWK9mgpJLP43eJV6AQcrgPgykSGEpY4BmrdOdWauWsHTzkZPv9NVwDy8l0U6V00XCVERA1w';
    	var compra={{$compra->id}};
    	var laravel_token='{{csrf_token()}}';
    	var url_pago='{{action('PagoController@realizar_pago')}}';
    </script>
    <script src="{{asset('public/payment/build.js')}}"></script>
   @endif
@endsection
