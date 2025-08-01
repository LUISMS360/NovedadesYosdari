@extends('layoutApp.app')
@section('title', 'Carrito de Compras')
@section('content')

<div class="container mt-5 mb-5">
    <h2 class="mb-4">🛒 Carrito de Compras</h2>

    @if(empty($carrito))
        <div class="alert alert-info">
            Tu carrito está vacío.
        </div>
    @else
        <div class="row">
            <!-- Columna izquierda: Productos -->
            <div class="col-md-8">
                <div class="card p-3 shadow-sm">
                    <h5 class="mb-3">Productos en tu carrito:</h5>
                    
                    @foreach($carrito as $item)
                        <!-- Card horizontal para cada producto -->
                        <div class="card mb-3 shadow-sm">
                            <div class="row g-0">
                                <div class="col-md-4 text-center p-2">
                                    <img src="{{ asset($item['imagen']) }}" alt="{{ $item['nombre'] }}" class="img-fluid rounded" style="max-height: 100px;">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title mb-1">{{ $item['nombre'] }}</h5>
                                        <p class="card-text mb-1">Precio: S/. {{ number_format($item['precio'], 2) }}</p>
                                        <p class="card-text mb-1">Cantidad: {{ $item['cantidad'] }}</p>
                                        <p class="card-text"><strong>Subtotal: S/. {{ number_format($item['precio'] * $item['cantidad'], 2) }}</strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Columna derecha: Totales -->
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5 class="mb-3">Resumen del pedido</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Total de Productos:</strong>
                        <span>{{ $total_productos }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <strong>Total a Pagar:</strong>
                        <span><strong>S/. {{ number_format($total_precio, 2) }}</strong></span>
                    </div>
                    <div class="container d-flex justity-content-center">
                        <a href="#" class="btn btn-success w-100">Procesar Pago</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@endsection
