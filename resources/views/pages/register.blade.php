@extends('layoutApp.app')
@section('title','Registro')
@section('content')
<div class="container d-flex justify-content-center align-items-center mt-5 mb-5" style="min-height: 90vh;">
  <div class="col-md-8 col-lg-6">
    <div class="card shadow rounded-4">
      <div class="card-body p-4">
        <h4 class="mb-4 text-center">Registrarse</h4>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('user.register') }}">
          @csrf
          <div class="mb-3">
            <label for="nombres" class="form-label">Nombres</label>
            <input type="text" class="form-control" id="nombres" name="nombres" value="{{ old('nombres') }}" required>
          </div>
          <div class="mb-3">
            <label for="apellidos" class="form-label">Apellidos</label>
            <input type="text" class="form-control" id="apellidos" name="apellidos" value="{{ old('apellidos') }}" required>
          </div>

          <div class="mb-3">
            <label for="gmail" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="gmail" name="gmail" value="{{ old('gmail') }}" required>
          </div>

          <div class="mb-3">
            <label for="direccion" class="form-label">Dirección</label>
            <input type="text" class="form-control" id="direccion" name="direccion" value="{{ old('direccion') }}" required>
          </div>

          <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono') }}" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>

          <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success">Registrarme</button>
          </div>
        </form>

        <div class="mt-3 text-center">
          ¿Ya tienes cuenta? <a href="{{ route('user.login.form') }}">Inicia sesión</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection