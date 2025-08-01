<div class="modal fade" id="productoModal" tabindex="-1" aria-labelledby="productoModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('carrito.agregar') }}">
      @csrf
      <input type="hidden" name="producto_id" id="inputProductoId">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="productoModalLabel">Producto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>

        <div class="modal-body">
          <img id="modalImagen" src="" class="img-fluid mb-3" alt="Imagen producto">
          <p><strong>Marca:</strong> <span id="modalMarca"></span></p>
          <p><strong>Categoría:</strong> <span id="modalCategoria"></span></p>
          <p><strong>Precio:</strong> <span id="modalPrecio"></span></p>

          <div class="d-flex align-items-center gap-2 mt-3">
            <button type="button" id="btnDecrement" class="btn btn-outline-secondary">-</button>
            <input type="number" name="cantidad" id="contadorInput" class="form-control text-center" value="1" min="1" max="10" style="width: 60px;">
            <button type="button" id="btnIncrement" class="btn btn-outline-secondary">+</button>
          </div>
        </div>

        <div class="modal-footer">
          <a id="modalVerDetalle" href="#" class="btn btn-link">Ver más detalles</a>
          <button type="submit" class="btn btn-primary">Agregar al carrito</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </form>
  </div>
</div>
