<div class="container mt-4 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div id="carruselImagenes" class="carousel slide border rounded-lg shadow-sm" data-bs-ride="carousel">
        <div class="carousel-inner" style="height: 400px;">
          
          <div class="carousel-item active">
            <img src="{{asset('asstes/img/carruselProductos/audifono.png')}}" class="d-block w-100 img-fluid" alt="Audífono" style="height: 400px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
              <h5>Audífonos inalámbricos</h5>
              <p>Disfruta de tu música con estilo y sin cables.</p>
            </div>
          </div>

          <div class="carousel-item">
            <img src="{{asset('asstes/img/carruselProductos/foco.png')}}" class="d-block w-100 img-fluid" alt="Foco inteligente" style="height: 400px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
              <h5>Foco inteligente LED</h5>
              <p>Ilumina tu espacio con tecnología inteligente.</p>
            </div>
          </div>

          <div class="carousel-item">
            <img src="{{asset('asstes/img/carruselProductos/humificador.png')}}" class="d-block w-100 img-fluid" alt="Humidificador" style="height: 400px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
              <h5>Humidificador aromático</h5>
              <p>Aporta frescura y aroma a tu ambiente.</p>
            </div>
          </div>

          <div class="carousel-item">
            <img src="{{asset('asstes/img/carruselProductos/mochila.png')}}" class="d-block w-100 img-fluid" alt="Mochila" style="height: 400px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
              <h5>Mochila multifuncional</h5>
              <p>Ideal para viajes, trabajo o estudio.</p>
            </div>
          </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carruselImagenes" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carruselImagenes" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Siguiente</span>
        </button>

        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carruselImagenes" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Imagen 1"></button>
          <button type="button" data-bs-target="#carruselImagenes" data-bs-slide-to="1" aria-label="Imagen 2"></button>
          <button type="button" data-bs-target="#carruselImagenes" data-bs-slide-to="2" aria-label="Imagen 3"></button>
          <button type="button" data-bs-target="#carruselImagenes" data-bs-slide-to="3" aria-label="Imagen 4"></button>
        </div>
      </div>
    </div>
  </div>
</div>
