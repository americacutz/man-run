@extends('app.master')

@section('titulo')
solicitudes
@endsection

@section('contenido')

   @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($solicitudes->count() > 0)
        <table class="table table-striped">
            <thead>
                  <tr>
                    <th>Usuario</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($solicitudes as $solicitud)
                    <tr>
                        <td>{{ $solicitud->receptor->name }}</td>
                        <td>
                            <form action="{{ url('/aceptarsolicitudamistad', $solicitud->id) }}" method="POST">
                                @method('PUT')
                                @csrf
                                <button type="submit" class="btn btn-success">Aceptar</button>
                            </form>
                            <form action="{{ url('/rechazarsolicitudamistad', $solicitud->id) }}" method="POST">
                                @method('DELETE')
                                @csrf
                                <button type="submit" class="btn btn-danger">Rechazar</button>
                            </form>
                        </td>
                    </tr>

                </table>
            </div>
        </div>

        </div>
        <!-- /.card-body -->
        <div class="card-footer">
          Footer
        </div>
        <!-- /.card-footer-->
    </div>
@endsection

@section('script')
    <script>
        new Vue({
            el:'#app',
            data:{
                registros:<?php echo json_encode($lista);?>
                ,url_editar:'{{action("SolicitudAmistadController@formulario")}}'
            }
            ,methods:{}
        });
    </script>
@endsection