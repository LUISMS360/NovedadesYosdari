@extends('layoutApp.app')
@section('title','Novedades Yosdari-Categorias')
@section('content')
<div class="container mt-4">
    <div class="row">
      {{-- Columna izquierda: acordeón --}}
        <x-acordeon-categorias></x-acordeon-categorias>
      {{-- Columna derecha: productos o box vacío --}}
      <div class="col-md-9 mb-5 mt-5">
        <div class="alert alert-info mt-3 fw-semibold fs-5">
            Resultado de búsqueda para: <span class="text-primary">"{{ $query }}"</span>
        </div>
        @if(isset($productos) && $productos->isNotEmpty())
          <div class="d-flex flex-wrap gap-3 overflow-auto" style="max-height: 600px;">
            @foreach($productos as $producto)
              <a href="#" 
                class="text-decoration-none text-dark" 
                data-bs-toggle="modal" 
                data-bs-target="#productoModal" 
                data-id="{{ $producto->id }}"
                data-nombre="{{ $producto->nombre }}"
                data-marca="{{ $producto->marca }}"
                data-categoria="{{ $producto->categoria->nombre }}"
                data-precio="{{ $producto->precio }}"
                data-imagen="{{ asset($producto->imagen) }}"
                data-url="{{ route('producto.show', ['id' => $producto->id]) }}"
                style="flex: 0 0 auto;"
              >
                <div class="card h-100" style="width: 18rem; min-height: 450px; display: flex; flex-direction: column;">
                  <div style="height: 280px; overflow: hidden;">
                    <img class="card-img-top h-100 w-100 object-fit-cover" src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" />
                  </div>
                  <div class="card-body d-flex flex-column justify-content-between">
                    <h4 class="card-title">{{ $producto->nombre }}</h4>
                    <p class="card-text mb-1"><strong>Marca:</strong> {{ $producto->marca }}</p>
                    <p class="card-text mb-1"><strong>Categoría:</strong> {{ $producto->categoria->nombre }}</p>
                    <p class="card-text"><strong>Precio:</strong> {{ $producto->precio }}</p>
                    </div>
                </a>
                <div class="card-footer d-flex justify-content-between align-items-center gap-2">
                <x-incrementador />
                <form action="{{ route('carrito.agregar') }}" method="POST">
                  @csrf
                  <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                  <input type="hidden" name="cantidad" value="1"> {{-- o puedes ajustar con el <x-incrementador /> --}}
                  <button type="submit" class="btn btn-primary flex-shrink-0 mt-2">
                      Agregar
                  </button>
              </form>
              </div>
                </div>              
            @endforeach
          </div>
        @else
          <x-box-img-categorias />
        @endif
      </div>
    </div>
  </div>
  @if(session('success'))
   <x-alert-swal></x-alert-swal>
  @endif
  <x-producto-unit></x-producto-unit>
@endsection
