
document.addEventListener('DOMContentLoaded', () => {
    const tipoUsuario = document.getElementById('id_tipo');
    const campoRefugio = document.getElementById('campo-refugio');

    // Si esta vista no contiene estos campos, no hacemos nada.
    if (!tipoUsuario || !campoRefugio) {
        return;
    }

    function toggleRefugio() {
        if (tipoUsuario.value === '3') {
            campoRefugio.style.display = 'flex';
        } else {
            campoRefugio.style.display = 'none';
        }
    }

    tipoUsuario.addEventListener('change', toggleRefugio);

    // Aplicar el estado inicial al cargar la página.
    toggleRefugio();
});

