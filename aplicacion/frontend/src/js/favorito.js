
document.addEventListener('DOMContentLoaded', () => {

    // --------------------------------------------------
    // AÑADIR Y ELIMINAR FAVORITOS
    // --------------------------------------------------

    document.addEventListener('submit', async (event) => {

        const formulario = event.target.closest('form.formulario-favorito');

        // No interceptar los formularios que no sean de favoritos.
        if (!formulario) {
            return;
        }

        event.preventDefault();

        const metodo = formulario.querySelector('[name="_method"]');
        const eliminar = metodo && metodo.value.toUpperCase() === 'DELETE';

        if (eliminar && !confirm('¿Quitar de favoritos?')) {
            return;
        }

        const boton = formulario.querySelector('button[type="submit"]');
        const tarjeta = formulario.closest('.tarjeta-listado');

        const textoOriginal = boton ? boton.textContent : '';

        if (boton) {
            boton.disabled = true;
            boton.textContent = eliminar ? 'Eliminando...' : 'Añadiendo...';
        }

        try {

            const parametros = new FormData(formulario);

            const resultado = await realizarPeticion(
                formulario.action,
                {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: parametros
                }
            );

            if (!resultado.success) {
                throw new Error(
                    resultado.error ||
                    (resultado.errors
                        ? resultado.errors.join(', ')
                        : 'No se pudo actualizar el favorito')
                );
            }

            // ------------------------------------------
            // ELIMINAR FAVORITO
            // ------------------------------------------

            if (eliminar) {

                if (tarjeta) {

                    // Eliminar tarjeta del listado.
                    tarjeta.remove();

                    const resultados = document.getElementById('resultados-favoritos');

                    if (resultados && !resultados.querySelector('.tarjeta-listado')) {
                        resultados.innerHTML =
                            '<p class="mensaje-vacio">No tienes animales favoritos todavía.</p>';
                    }

                } else {

                    // Actualizar botón del detalle del animal.
                    if (metodo) {
                        metodo.remove();
                    }

                    if (boton) {
                        boton.textContent = 'Añadir a favoritos';
                    }
                }

                mostrarMensaje(
                    'success',
                    resultado.message || 'Favorito eliminado correctamente'
                );

            } else {

                // --------------------------------------
                // AÑADIR FAVORITO
                // --------------------------------------

                // Añadir el método DELETE para poder quitarlo después.
                if (!metodo) {
                    const nuevoMetodo = document.createElement('input');
                    nuevoMetodo.type = 'hidden';
                    nuevoMetodo.name = '_method';
                    nuevoMetodo.value = 'DELETE';

                    formulario.appendChild(nuevoMetodo);
                }

                if (boton) {
                    boton.textContent = 'Quitar de favoritos';
                }

                mostrarMensaje(
                    'success',
                    resultado.message || 'Añadido a favoritos correctamente'
                );
            }

        } catch (error) {

            console.error(error);

            mostrarMensaje('errors', error.message);

            if (boton) {
                boton.textContent = textoOriginal;
            }

        } finally {

            if (boton) {
                boton.disabled = false;
            }
        }
    });

});