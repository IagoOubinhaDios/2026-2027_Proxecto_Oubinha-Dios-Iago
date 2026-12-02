
document.addEventListener('DOMContentLoaded', () => {

    // --------------------------------------------------
    // FILTRADO DE COMENTARIOS
    // --------------------------------------------------

    const formularioFiltros = document.getElementById('filtros-comentarios');
    const resultados = document.getElementById('resultados-comentarios');

    configurarFiltros(
        formularioFiltros,
        resultados,
        formularioFiltros?.action || '/comentarios',
        crearTarjetaComentario,
        'No hay comentarios con esos filtros.',
        'No se pudieron cargar los comentarios.',
        true,
        'mensaje-vacio',
        'tarjetas-grid tarjetas-mensajes'
    );


    // --------------------------------------------------
    // CREACIÓN DE TARJETAS DE COMENTARIOS
    // --------------------------------------------------

    function crearTarjetaComentario(comentario) {

        const tarjeta = document.createElement('article');
        tarjeta.classList.add('tarjeta-listado');

        tarjeta.addEventListener('click', () => {
            window.location.href =
                formularioFiltros.dataset.baseUrl + '/' +
                comentario.id_comentario;
        });

        // Usuario

        const usuario = document.createElement('p');
        usuario.classList.add('detalle');

        const etiquetaUsuario = document.createElement('strong');
        etiquetaUsuario.textContent = 'Usuario:';

        usuario.appendChild(etiquetaUsuario);

        usuario.appendChild(
            document.createTextNode(
                ' ' + (comentario.nombre_usuario || 'Usuario desconocido')
            )
        );

        // Puntuación

        const puntuacion = document.createElement('p');
        puntuacion.classList.add('detalle');

        const etiquetaPuntuacion = document.createElement('strong');
        etiquetaPuntuacion.textContent = 'Puntuación:';

        puntuacion.appendChild(etiquetaPuntuacion);

        puntuacion.appendChild(
            document.createTextNode(
                ' ' + (
                    comentario.puntuacion !== null
                        ? comentario.puntuacion
                        : 'Sin puntuación'
                )
            )
        );

        // Contenido

        const contenido = document.createElement('p');
        contenido.classList.add('detalle');
        contenido.textContent = comentario.contenido || '';

        tarjeta.appendChild(usuario);
        tarjeta.appendChild(puntuacion);
        tarjeta.appendChild(contenido);

        return tarjeta;
    }


    // --------------------------------------------------
    // MODIFICACIÓN DE COMENTARIO
    // --------------------------------------------------

    const formularioComentario = document.querySelector('form.comentario-card');

    if (formularioComentario) {

        formularioComentario.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioComentario);

            const boton = formularioComentario.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
            }

            try {

                const resultado = await realizarPeticion(
                    formularioComentario.action,
                    {
                        method: 'POST',
                        body: parametros
                    }
                );

                if (!resultado.success) {

                    const errores = resultado.errors
                        ? resultado.errors.join(', ')
                        : resultado.error || 'No se pudo modificar el comentario';

                    throw new Error(errores);
                }

                // Actualizar el contenido y la puntuación.

                const contenido = formularioComentario.querySelector('[name="contenido"]');
                const puntuacion = formularioComentario.querySelector('[name="puntuacion"]');

                if (contenido) {
                    contenido.value = resultado.contenido;
                }

                if (puntuacion) {
                    puntuacion.value = resultado.puntuacion;
                }

                // Mostrar confirmación.

                mostrarMensaje(
                    'success',
                    resultado.message || 'Comentario actualizado correctamente'
                );

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Modificar';
                }
            }
        });
    }


    // --------------------------------------------------
    // CREACIÓN DE COMENTARIO
    // --------------------------------------------------

    const formularioCrear = document.getElementById('formulario-crear-comentario');

    if (formularioCrear) {

        formularioCrear.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioCrear);

            const boton = formularioCrear.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Publicando...';
            }

            try {

                const resultado = await realizarPeticion(
                    formularioCrear.action,
                    {
                        method: 'POST',
                        body: parametros
                    }
                );

                if (!resultado.success) {

                    const errores = resultado.errors
                        ? resultado.errors.join(', ')
                        : resultado.error || 'No se pudo publicar el comentario';

                    throw new Error(errores);
                }

                window.location.href = resultado.redirect;

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Publicar comentario';
                }
            }
        });
    }


    // --------------------------------------------------
    // ELIMINACIÓN DE COMENTARIO
    // --------------------------------------------------

    const formularioEliminar = document.getElementById('formulario-eliminar-comentario');

    if (formularioEliminar) {

        formularioEliminar.addEventListener('submit', async (event) => {

            event.preventDefault();

            if (!confirm('¿Estás seguro de que deseas eliminar este comentario?')) {
                return;
            }

            const boton = formularioEliminar.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Eliminando...';
            }

            try {

                const resultado = await realizarPeticion(
                    formularioEliminar.action,
                    {
                        method: 'DELETE'
                    }
                );

                if (!resultado.success) {
                    throw new Error(
                        resultado.error || 'No se pudo eliminar el comentario'
                    );
                }

                window.location.href = resultado.redirect;

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Eliminar comentario';
                }
            }
        });
    }

});