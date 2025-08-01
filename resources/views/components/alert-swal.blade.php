<script>
    Swal.fire({
        title: '¡Agregado al carrito!',
        text: '{{ session("success") }}',
        icon: 'success',
        showConfirmButton: false,
        timer: 2000,
        toast: true,
        position: 'top-end'
    });
</script>