<div class="box-acordeon">
    <div class="accordion" id="accordionExample">
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingOne">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            Categorias
          </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="box-categorias">
              <a type="button" class="btn btn-dark box-categorias-item" href="{{ route('categorias.mostrar', ['categoria' => 'Accesorios']) }}">Accesorios</a>              
              <a type="button" class="btn btn-dark box-categorias-item" href="{{ route('categorias.mostrar', ['categoria' => 'Cuidado Personal']) }}">Cuidado Personal</a>
              <a type="button" class="btn btn-dark box-categorias-item" href="{{ route('categorias.mostrar', ['categoria' => 'Electrónica']) }}">Electronica</a>
              <a type="button" class="btn btn-dark box-categorias-item" href="{{ route('categorias.mostrar', ['categoria' => 'Escolares']) }}">Escolares</a>
              <a type="button" class="btn btn-dark box-categorias-item" href="{{ route('categorias.mostrar', ['categoria' => 'Hogar']) }}">Hogar</a>
              <a type="button" class="btn btn-dark box-categorias-item" href="{{ route('categorias.mostrar', ['categoria' => 'Juguetes y Regalos']) }}">Juguetes y regalos</a>
              <a type="button" class="btn btn-dark box-categorias-item" href="{{ route('categorias.mostrar', ['categoria' => 'Limpieza']) }}">Limpieza</a>
              <a type="button" class="btn btn-dark box-categorias-item" href="{{ route('categorias.mostrar', ['categoria' => 'Otros']) }}">Otros</a>
            </div>            
          </div>
        </div>
      </div>
    </div>
</div>

</div>


