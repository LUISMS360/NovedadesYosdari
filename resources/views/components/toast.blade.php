<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080;">
  <div id="liveToast" 
       class="toast align-items-center text-white border-0 show" 
       role="alert" 
       aria-live="assertive" 
       aria-atomic="true"
       style="background-color: #198754; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-radius: 0.75rem; min-width: 280px;">
    <div class="d-flex">
      <div class="toast-body fw-semibold">
        {{ session('success') }}
      </div>
      <button type="button" 
              class="btn-close btn-close-white me-2 m-auto" 
              data-bs-dismiss="toast" 
              aria-label="Close"></button>
    </div>
  </div>
</div>