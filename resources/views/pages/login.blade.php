@extends('layoutApp.app')
@section('title', 'Login')
@section('content')

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow rounded-4">
      <div class="card-body p-4">
        <h4 class="mb-4 text-center">Iniciar Sesión</h4>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('user.login') }}">
          @csrf

          <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">Ingresar</button>
          </div>
        </form>

        <div class="mt-3 text-center">
          <a href="#">¿Olvidaste tu contraseña?</a>
        </div>

        <div class="mt-3 text-center">
          <span>¿No tienes una cuenta?</span>
          <a href="{{ route('user.register.form') }}" class="ms-1">Regístrate aquí</a>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection