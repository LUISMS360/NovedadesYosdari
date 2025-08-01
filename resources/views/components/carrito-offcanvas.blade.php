<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCarrito" aria-labelledby="offcanvasCarritoLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasCarritoLabel">🛒 Tu Carrito</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
  </div>
  <div class="offcanvas-body p-3">

    @if(empty(session('carrito')))
      <div class="alert alert-info">
        Tu carrito está vacío.
      </div>
    @else
      <div class="carrito-box" style="max-height: 60vh; overflow-y: auto;">
        @foreach(session('carrito') as $item)
          <div class="card mb-3">
            <div class="row g-0">
              <div class="col-4">
                <img src="{{ asset($item['imagen']) }}" class="img-fluid rounded-start" alt="{{ $item['nombre'] }}">
              </div>
              <div class="col-8">
                <div class="card-body py-2">
                  <h6 class="card-title">{{ $item['nombre'] }}</h6>
                  <p class="card-text mb-1"><small class="text-muted">Cantidad: {{ $item['cantidad'] }}</small></p>
                  <p class="card-text mb-1">S/. {{ number_format($item['precio'], 2) }}</p>
                  <p class="card-text"><small>Subtotal: S/. {{ number_format($item['precio'] * $item['cantidad'], 2) }}</small></p>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-3 border-top pt-2">
        <p class="mb-1"><strong>Total productos:</strong> {{ collect(session('carrito'))->sum('cantidad') }}</p>
        <p class="mb-0"><strong>Total a pagar:</strong> S/. {{ number_format(collect(session('carrito'))->reduce(fn($total, $item) => $total + ($item['precio'] * $item['cantidad']), 0), 2) }}</p>
      </div>
    @endif
    <div class="d-flex justify-content-center mt-5">
        <a href="{{ route('carrito.obtener') }}" class="btn btn-primary w-50">Ir al carrito</a>
    </div>
  </div>
</div>