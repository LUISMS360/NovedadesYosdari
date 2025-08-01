 <div id="loading-overlay" style="
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            color: white;
            font-size: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            ">
            ...Cargando Producto
        </div>


<div id="producto-unitario" data-nombre="{{ $nombreProducto }}"></div>

  <script src="{{ asset('asstes/js/producto-get.js') }}"></script>
</div>
