@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">{{ __('Enviar solicitud de amistad') }}</div>

          <div class="card-body">
            <form method="POST" action="{{ route('enviar_solicitud') }}">
              @csrf

              <div class="form-group row">
                <label for="usuario" class="col-md-4 col-form-label text-md-right">{{ __('Usuario') }}</label>

                <div class="col-md-6">
                  <select id="usuario" name="usuario" class="form-control" required>
                    <option value="" selected disabled hidden>Selecciona un usuario</option>
                    @foreach ($usuarios as $usuario)
                      <option value="{{ $usuario->id }}">{{ $usuario->nombre }}</option>
                    @endforeach
                  </select>

                  @error('usuario')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
                </div>
              </div>

              <div class="form-group row">
                <label for="mensaje" class="col-md-4 col-form-label text-md-right">{{ __('Mensaje') }}</label>

                <div class="col-md-6">
                  <textarea id="mensaje" name="mensaje" class="form-control"></textarea>

                  @error('mensaje')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
                </div>
              </div>

              <div class="form-group row mb-0">
                <div class="col-md-6 offset-md-4">
                  <button type="submit" class="btn btn-primary">
                    {{ __('Enviar solicitud') }}
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
