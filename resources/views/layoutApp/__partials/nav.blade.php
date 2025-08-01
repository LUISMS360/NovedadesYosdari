<nav class="navbar navbar-expand-lg navbar-dark bg-fucsia nav-main w-100">
  <div class="container-fluid">
    <a class="navbar-brand nav-item" id="nav-item-logo" href="#">Novedades Yosdari</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="{{ route('/') }}">Inicio</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            Productos
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="{{ route('categorias.index') }}">Categorias</a></li>
            <li><a class="dropdown-item" href="#">Novedades</a></li>
            <li><a class="dropdown-item" href="#">Ofertas</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="#">Nosotros</a>
        </li>
      </ul>

      <!-- Agrupar elementos del lado derecho -->
      <div class="d-flex align-items-center gap-3">
        <!-- Formulario de búsqueda -->
        <form class="d-flex" method="GET" action="{{ route('buscar') }}">
          <input class="form-control me-2" type="search" name="q" placeholder="Buscar productos..." aria-label="Buscar">
          <button class="btn btn-outline-danger" style="color:white;" type="submit">Buscar</button>
        </form>

        <!-- Mostrar según si está autenticado como cliente -->
        @auth('clientes')
            <div class="user-menu position-relative">
            <span class="user-info text-white d-flex align-items-center gap-2">
              <i class="bi bi-person-circle" style="font-size: 1.5rem;"></i>
              <span class="fw-semibold">{{ auth('clientes')->user()->nombres }}</span>
            </span>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
              @csrf
            </form>
            <!-- Opción de Salir -->
            <div class="logout-option position-absolute">
              <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="d-flex align-items-center gap-1 text-decoration-none text-dark">
                <i class="bi bi-box-arrow-right"></i>
                <span>Salir</span>
              </a>
            </div>
          </div>
        @else
            <a class="btn btn-outline-light d-flex align-items-center gap-1" href="{{ route('user.login.form') }}">
                <i class="bi bi-person-circle" style="font-size: 1.2rem;"></i>
                Iniciar Sesión
            </a>
        @endauth

        <!-- Carrito -->
        <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCarrito" aria-controls="offcanvasCarrito">
          <i class="bi bi-cart" style="font-size: 1.5rem; color: white;"></i>
          <span id="carrito-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            {{ session('carrito_count', 0) }}
            <span class="visually-hidden">productos en el carrito</span>
          </span>
        </a>
      </div>
    </div>
  </div>
</nav>


