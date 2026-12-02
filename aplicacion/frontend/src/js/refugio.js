
document.addEventListener('DOMContentLoaded', () => {

    // --------------------------------------------------
    // FILTRADO DE REFUGIOS
    // --------------------------------------------------

    const formularioFiltros = document.getElementById('filtros-refugios');
    const resultados = document.getElementById('resultados-refugios');

    if (formularioFiltros && resultados) {

        configurarFiltros(
            formularioFiltros,
            resultados,
            '/refugios',
            crearTarjetaRefugio,
            'No se encontraron refugios.',
            'No se pudieron cargar los refugios.',
            false,
            'detalle-vacio'
        );
    }


    // --------------------------------------------------
    // CREAR TARJETA DE REFUGIO
    // --------------------------------------------------

    function crearTarjetaRefugio(refugio) {

        const tarjeta = document.createElement('article');
        tarjeta.classList.add('tarjeta-listado');

        tarjeta.addEventListener('click', () => {
            window.location.href = '/refugios/' + refugio.id_refugio;
        });

        // Fotografía

        const contenedorImagen = document.createElement('div');
        contenedorImagen.classList.add('imagen-contenedor');

        const imagen = document.createElement('img');

        const fotografia = (refugio.fotografia || '').trim();

        imagen.src = fotografia
            ? (
                fotografia.startsWith('/')
                    ? fotografia
                    : '/uploads/refugios/' +
                      fotografia.replace(/^\/+/, '')
            )
            : '/assets/img/Refugio.png';

        imagen.alt = refugio.nombre || 'Refugio';

        imagen.onerror = () => {
            imagen.onerror = null;
            imagen.src = '/assets/img/Refugio.png';
        };

        contenedorImagen.appendChild(imagen);

        // Nombre

        const nombre = document.createElement('h2');
        nombre.classList.add('nombre');
        nombre.textContent = refugio.nombre || 'Sin nombre';

        // Ubicación

        const ubicacion = document.createElement('p');
        ubicacion.classList.add('detalle');

        ubicacion.textContent = refugio.ciudad || '';

        if (refugio.provincia) {
            ubicacion.textContent +=
                ' (' + refugio.provincia + ') - ' +
                (refugio.comunidad || '');
        }

        // Teléfono

        const telefono = document.createElement('p');
        telefono.classList.add('detalle');

        const etiquetaTelefono = document.createElement('strong');
        etiquetaTelefono.textContent = 'Teléfono:';

        telefono.appendChild(etiquetaTelefono);

        telefono.appendChild(
            document.createTextNode(
                ' ' + (refugio.telefono || 'No disponible')
            )
        );

        // Email

        const email = document.createElement('p');
        email.classList.add('detalle');

        const etiquetaEmail = document.createElement('strong');
        etiquetaEmail.textContent = 'Email:';

        email.appendChild(etiquetaEmail);

        email.appendChild(
            document.createTextNode(' ' + (refugio.email || ''))
        );

        tarjeta.append(
            contenedorImagen,
            nombre,
            ubicacion,
            telefono,
            email
        );

        return tarjeta;
    }


    // --------------------------------------------------
    // MODIFICACIÓN DE REFUGIO
    // --------------------------------------------------

    const formularioRefugio = document.querySelector('form.refugio-card');

    if (formularioRefugio) {

        formularioRefugio.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioRefugio);

            const boton = formularioRefugio.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
            }

            try {

                const resultado = await realizarPeticion(
                    formularioRefugio.action,
                    {
                        method: 'POST',
                        body: parametros
                    }
                );

                if (!resultado.success) {
                    throw new Error(
                        resultado.error || 'No se pudo actualizar el refugio'
                    );
                }

                // Actualizar el nombre del refugio.

                const titulo = formularioRefugio.querySelector('.detalle-nombre');

                if (titulo) {
                    if (titulo.tagName === 'INPUT') {
                        titulo.value = resultado.nombre;
                    } else {
                        titulo.textContent = resultado.nombre;
                    }
                }

                // Actualizar la fotografía.

                const imagen = formularioRefugio.querySelector('.detalle-imagen');

                if (imagen) {

                    imagen.src = resultado.fotografia
                        ? (
                            resultado.fotografia.startsWith('/')
                                ? resultado.fotografia
                                : '/uploads/refugios/' +
                                  resultado.fotografia.replace(/^\/+/, '')
                        )
                        : '/assets/img/Refugio.png';

                    imagen.onerror = () => {
                        imagen.onerror = null;
                        imagen.src = '/assets/img/Refugio.png';
                    };
                }

                // Mostrar confirmación.

                mostrarMensaje(
                    'success',
                    resultado.message || 'Refugio actualizado correctamente'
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
    // CREACIÓN DE REFUGIO
    // --------------------------------------------------

    const formularioCrear = document.getElementById('formulario-crear-refugio');

    if (formularioCrear) {

        formularioCrear.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioCrear);

            const boton = formularioCrear.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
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
                        : resultado.error || 'No se pudo crear el refugio';

                    throw new Error(errores);
                }

                window.location.href = resultado.redirect || '/refugios';

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Crear';
                }
            }
        });
    }


    // --------------------------------------------------
    // ELIMINACIÓN DE REFUGIO
    // --------------------------------------------------

    const formularioEliminar = document.getElementById('formulario-eliminar-refugio');

    if (formularioEliminar) {

        formularioEliminar.addEventListener('submit', async (event) => {

            event.preventDefault();

            if (!confirm('¿Estás seguro de que deseas eliminar este refugio?')) {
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
                        resultado.error || 'No se pudo eliminar el refugio'
                    );
                }

                window.location.href = resultado.redirect || '/refugios';

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Eliminar';
                }
            }
        });
    }

});