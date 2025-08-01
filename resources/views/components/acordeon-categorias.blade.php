
<div class="col-md-3">
  <div class="accordion w-100" id="accordionCategorias">
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingCategorias">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCategorias" aria-expanded="true" aria-controls="collapseCategorias">
          Categorías
        </button>
      </h2>
      <div id="collapseCategorias" class="accordion-collapse collapse show" aria-labelledby="headingCategorias" data-bs-parent="#accordionCategorias">
        <div class="accordion-body">
          <div class="d-grid gap-2">
            <a class="btn btn-outline-dark" href="{{ route('productos.index', ['categoria' => 'Accesorios']) }}">Accesorios</a>
            <a class="btn btn-outline-dark" href="{{ route('productos.index', ['categoria' => 'Cuidado Personal']) }}">Cuidado Personal</a>
            <a class="btn btn-outline-dark" href="{{ route('productos.index', ['categoria' => 'Electrónica']) }}">Electrónica</a>
            <a class="btn btn-outline-dark" href="{{ route('productos.index', ['categoria' => 'Escolares']) }}">Escolares</a>
            <a class="btn btn-outline-dark" href="{{ route('productos.index', ['categoria' => 'Hogar']) }}">Hogar</a>
            <a class="btn btn-outline-dark" href="{{ route('productos.index', ['categoria' => 'Juguetes y Regalos']) }}">Juguetes y Regalos</a>
            <a class="btn btn-outline-dark" href="{{ route('productos.index', ['categoria' => 'Limpieza']) }}">Limpieza</a>
            <a class="btn btn-outline-dark" href="{{ route('productos.index', ['categoria' => 'Otros']) }}">Otros</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


