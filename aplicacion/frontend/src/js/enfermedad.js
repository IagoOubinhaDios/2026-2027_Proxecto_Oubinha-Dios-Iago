
document.addEventListener('DOMContentLoaded', () => {

    // --------------------------------------------------
    // FILTRADO DE ENFERMEDADES
    // --------------------------------------------------

    const formularioFiltros = document.getElementById('filtros-enfermedades');
    const resultados = document.getElementById('resultados-enfermedades');

    configurarFiltros(
        formularioFiltros,
        resultados,
        '/enfermedades',
        crearTarjetaEnfermedad,
        'No hay enfermedades con esos filtros.',
        'No se pudieron cargar las enfermedades.',
        true
    );


    // --------------------------------------------------
    // CREACIÓN DE TARJETAS DE ENFERMEDADES
    // --------------------------------------------------

    function crearTarjetaEnfermedad(enfermedad) {

        const tarjeta = document.createElement('article');
        tarjeta.classList.add('tarjeta-listado', 'sin-imagen');

        tarjeta.addEventListener('click', () => {
            window.location.href =
                '/enfermedades/' + enfermedad.id_enfermedad;
        });

        // Nombre

        const nombre = document.createElement('h2');
        nombre.classList.add('nombre');
        nombre.textContent = enfermedad.nombre || 'Sin nombre';

        // Descripción

        const descripcion = document.createElement('p');
        descripcion.classList.add('detalle');
        descripcion.textContent = enfermedad.descripcion || '';

        // Tratamiento

        const tratamiento = document.createElement('p');
        tratamiento.classList.add('detalle');

        const etiquetaTratamiento = document.createElement('strong');
        etiquetaTratamiento.textContent = 'Tratamiento:';

        tratamiento.appendChild(etiquetaTratamiento);

        tratamiento.appendChild(
            document.createTextNode(
                ' ' + (enfermedad.tratamiento || 'Sin tratamiento')
            )
        );

        // Contagiosa

        const contagiosa = document.createElement('p');
        contagiosa.classList.add('detalle');

        const etiquetaContagiosa = document.createElement('strong');
        etiquetaContagiosa.textContent = 'Contagiosa:';

        contagiosa.appendChild(etiquetaContagiosa);

        contagiosa.appendChild(
            document.createTextNode(
                ' ' + (
                    Number(enfermedad.contagiosa) === 1
                        ? 'Sí'
                        : 'No'
                )
            )
        );

        tarjeta.appendChild(nombre);
        tarjeta.appendChild(descripcion);
        tarjeta.appendChild(tratamiento);
        tarjeta.appendChild(contagiosa);

        return tarjeta;
    }


    // --------------------------------------------------
    // MODIFICACIÓN DE ENFERMEDAD
    // --------------------------------------------------

    const formularioEnfermedad = document.querySelector('form.enfermedad-card');

    if (formularioEnfermedad) {

        formularioEnfermedad.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioEnfermedad);

            const boton = formularioEnfermedad.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
            }

            try {

                const resultado = await realizarPeticion(
                    formularioEnfermedad.action,
                    {
                        method: 'POST',
                        body: parametros
                    }
                );

                if (!resultado.success) {

                    const errores = resultado.errors
                        ? resultado.errors.join(', ')
                        : resultado.error || 'No se pudo modificar la enfermedad';

                    throw new Error(errores);
                }

                // Actualizar los campos.

                const nombre = formularioEnfermedad.querySelector('.detalle-nombre');
                const descripcion = formularioEnfermedad.querySelector('[name="descripcion"]');
                const tratamiento = formularioEnfermedad.querySelector('[name="tratamiento"]');
                const contagiosa = formularioEnfermedad.querySelector('[name="contagiosa"]');

                if (nombre) {
                    nombre.value = resultado.nombre;
                }

                if (descripcion) {
                    descripcion.value = resultado.descripcion;
                }

                if (tratamiento) {
                    tratamiento.value = resultado.tratamiento;
                }

                if (contagiosa) {
                    contagiosa.value = String(resultado.contagiosa);
                }

                // Mostrar confirmación.

                mostrarMensaje(
                    'success',
                    resultado.message || 'Enfermedad actualizada correctamente'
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
    // CREACIÓN DE ENFERMEDAD
    // --------------------------------------------------

    const formularioCrear = document.getElementById('formulario-crear-enfermedad');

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
                        : resultado.error || 'No se pudo crear la enfermedad';

                    throw new Error(errores);
                }

                window.location.href = resultado.redirect || '/enfermedades';

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Guardar enfermedad';
                }
            }
        });
    }


    // --------------------------------------------------
    // ELIMINACIÓN DE ENFERMEDAD
    // --------------------------------------------------

    const formularioEliminar = document.getElementById('formulario-eliminar-enfermedad');

    if (formularioEliminar) {

        formularioEliminar.addEventListener('submit', async (event) => {

            event.preventDefault();

            if (!confirm('¿Estás seguro de que deseas eliminar esta enfermedad?')) {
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
                        resultado.error || 'No se pudo eliminar la enfermedad'
                    );
                }

                window.location.href = resultado.redirect || '/enfermedades';

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Eliminar enfermedad';
                }
            }
        });
    }

});