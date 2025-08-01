const productoModal = document.getElementById('productoModal');

productoModal.addEventListener('show.bs.modal', function (event) {
  const trigger = event.relatedTarget;

  const imagen = trigger.getAttribute('data-imagen');
  const marca = trigger.getAttribute('data-marca');
  const categoria = trigger.getAttribute('data-categoria');
  const precio = trigger.getAttribute('data-precio');
  const url = trigger.getAttribute('data-url');
  const productoId = trigger.getAttribute('data-id'); // 👈 nuevo

  // Insertar los datos en el modal
  document.getElementById('modalImagen').src = imagen;
  document.getElementById('modalImagen').alt = marca;
  document.getElementById('modalMarca').textContent = marca;
  document.getElementById('modalCategoria').textContent = categoria;
  document.getElementById('modalPrecio').textContent = precio;
  document.getElementById('modalVerDetalle').href = url;
  document.getElementById('inputProductoId').value = productoId; // 👈 nuevo

  // Reiniciar el contador del modal
  const input = document.getElementById('contadorInput');
  input.value = 1;

  const btnDecrement = document.getElementById('btnDecrement');
  const btnIncrement = document.getElementById('btnIncrement');

  btnDecrement.onclick = () => {
    let current = parseInt(input.value);
    if (current > 1) input.value = current - 1;
  };

  btnIncrement.onclick = () => {
    let current = parseInt(input.value);
    if (current < 10) input.value = current + 1;
  };
});

// ========================
// Contadores en las tarjetas
// ========================

document.querySelectorAll('.btnIncrement').forEach(btn => {
  btn.addEventListener('click', () => {
    const input = btn.closest('div').querySelector('.contadorInput');
    let current = parseInt(input.value);
    if (current < 10) input.value = current + 1;
  });
});

document.querySelectorAll('.btnDecrement').forEach(btn => {
  btn.addEventListener('click', () => {
    const input = btn.closest('div').querySelector('.contadorInput');
    let current = parseInt(input.value);
    if (current > 1) input.value = current - 1;
  });
});
