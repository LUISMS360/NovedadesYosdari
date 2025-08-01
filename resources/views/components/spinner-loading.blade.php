<!-- Modal Spinner -->
<style>
  .modal-backdrop.show {
    background-color: rgba(255, 255, 255, 0.8) !important; /* fondo blanco semi-transparente */
  }
</style>

<div class="modal fade" id="spinnerModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-fullscreen d-flex justify-content-center align-items-center">
    <div class="modal-content bg-transparent border-0 shadow-none d-flex justify-content-center align-items-center">
      <div class="spinner-border text-danger" role="status" style="width: 4rem; height: 4rem;">
        <span class="visually-hidden">Cargando...</span>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var spinnerModal = new bootstrap.Modal(document.getElementById('spinnerModal'));
    spinnerModal.show();

    setTimeout(() => {
      spinnerModal.hide();

      // Mostrar alerta personalizada después que se oculta el spinner
      const event = new CustomEvent('mostrar-alerta-swal');
      window.dispatchEvent(event);
    }, 1000); // puedes aumentar a 2000 si quieres que dure más
  });
</script>