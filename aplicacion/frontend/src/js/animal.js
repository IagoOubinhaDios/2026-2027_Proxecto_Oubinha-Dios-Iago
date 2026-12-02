
document.addEventListener('DOMContentLoaded', () => {

    // --------------------------------------------------
    // FILTROS DE ANIMALES
    // --------------------------------------------------

    const formulario = document.getElementById('filtros-animales');
    const resultados = document.getElementById('resultados-animales');

    if (formulario && resultados) {

        configurarFiltros(
            formulario,
            resultados,
            '/animales',
            crearTarjetaAnimal,
            'No hay animales con esos filtros.',
            'No se pudieron cargar los animales.'
        );
    }


    // --------------------------------------------------
    // CREAR TARJETA DE ANIMAL
    // --------------------------------------------------

    function crearTarjetaAnimal(animal) {

        const tarjeta = document.createElement('article');
        tarjeta.classList.add('tarjeta-listado');

        tarjeta.addEventListener('click', () => {
            window.location.href = `/animales/${animal.id_animal}`;
        });

        // Fotografía

        const imagenContenedor = document.createElement('div');
        imagenContenedor.classList.add('imagen-contenedor');

        const imagen = document.createElement('img');

        const fotografia = (animal.fotografia || '').trim();

        const fotoAnimal = fotografia
            ? (
                fotografia.startsWith('/')
                    ? fotografia
                    : '/uploads/animales/' +
                      fotografia.replace(/^\/+/, '').replace(/^animales\//, '')
            )
            : '/assets/img/LogoPawtnersFurever2.png';

        imagen.src = fotoAnimal;
        imagen.alt = animal.nombre;

        imagen.onerror = () => {
            imagen.onerror = null;
            imagen.src = '/assets/img/LogoPawtnersFurever2.png';
        };

        imagenContenedor.appendChild(imagen);

        // Nombre

        const titulo = document.createElement('h2');
        titulo.classList.add('nombre');
        titulo.textContent = animal.nombre;

        // Información

        const informacion = document.createElement('div');

        const especie = document.createElement('p');
        especie.classList.add('detalle');
        especie.textContent = animal.especie;

        if (animal.raza) {
            especie.textContent += ' - ' + animal.raza;
        }

        const edad = document.createElement('p');
        edad.classList.add('detalle');
        edad.textContent = 'Edad: ' + (animal.edad ?? '');

        const sexo = document.createElement('p');
        sexo.classList.add('detalle');
        sexo.textContent = 'Sexo: ' + (animal.sexo ?? '');

        informacion.append(especie, edad, sexo);

        tarjeta.append(
            imagenContenedor,
            titulo,
            informacion
        );

        return tarjeta;
    }


    // --------------------------------------------------
    // MODIFICAR ANIMAL
    // --------------------------------------------------

    const formularioAnimal = document.querySelector('form.animal-card');

    if (formularioAnimal) {

        formularioAnimal.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioAnimal);

            const boton = formularioAnimal.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
            }

            try {

                const resultado = await realizarPeticion(
                    formularioAnimal.action,
                    {
                        method: 'POST',
                        body: parametros
                    }
                );

                if (!resultado.success) {
                    throw new Error(
                        resultado.error || 'No se pudo actualizar el animal'
                    );
                }

                // Actualizar el nombre del animal

                const titulo = formularioAnimal.querySelector('.detalle-nombre');

                if (titulo) {
                    titulo.textContent = resultado.nombre;
                }

                // Actualizar la fotografía

                const imagen = formularioAnimal.querySelector('.detalle-imagen');

                if (imagen) {

                    imagen.src = resultado.fotografia
                        ? (
                            resultado.fotografia.startsWith('/')
                                ? resultado.fotografia
                                : '/uploads/animales/' +
                                  resultado.fotografia.replace(/^\/+/, '')
                        )
                        : '/assets/img/LogoPawtnersFurever2.png';

                    imagen.onerror = () => {
                        imagen.onerror = null;
                        imagen.src = '/assets/img/LogoPawtnersFurever2.png';
                    };

                }

                // Mostrar confirmación

                mostrarMensaje(
                    'success',
                    resultado.message || 'Animal actualizado correctamente'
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
    // CREAR ANIMAL
    // --------------------------------------------------

    const formularioCrear = document.getElementById('formulario-crear-animal');

    if (formularioCrear) {

        formularioCrear.addEventListener('submit', async (event) => {

            event.preventDefault();

            const boton = formularioCrear.querySelector('button[type="submit"]');

            const datos = new FormData(formularioCrear);

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Creando...';
            }

            try {

                const resultado = await realizarPeticion(
                    formularioCrear.action,
                    {
                        method: 'POST',
                        body: datos
                    }
                );

                if (!resultado.success) {

                    const errores = resultado.errors || [
                        resultado.error || 'No se pudo crear el animal'
                    ];

                    throw new Error(errores.join('\n'));
                }

                window.location.assign(resultado.redirect);

            } catch (error) {

                console.error(error);
                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Guardar animal';
                }

            }

        });

    }


    // --------------------------------------------------
    // ELIMINAR ANIMAL
    // --------------------------------------------------

    const formularioEliminar = document.getElementById('formulario-eliminar-animal');

    if (formularioEliminar) {

        formularioEliminar.addEventListener('submit', async (event) => {

            event.preventDefault();

            const confirmar = confirm(
                '¿Estás seguro de que quieres eliminar este animal?'
            );

            if (!confirmar) {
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
                        resultado.error || 'No se pudo eliminar el animal'
                    );
                }

                window.location.assign(resultado.redirect);

            } catch (error) {

                console.error(error);
                mostrarMensaje('errors', error.message);

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Eliminar animal';
                }

            }

        });

    }

});

