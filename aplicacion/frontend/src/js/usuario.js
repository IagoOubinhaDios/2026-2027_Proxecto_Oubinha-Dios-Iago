
document.addEventListener('DOMContentLoaded', () => {

    // --------------------------------------------------
    // MOSTRAR/OCULTAR EL CAMPO REFUGIO
    // --------------------------------------------------

    const tipoUsuario = document.getElementById('id_tipo');
    const campoRefugio = document.getElementById('campo-refugio');

    if (tipoUsuario && campoRefugio) {

        function toggleRefugio() {
            campoRefugio.style.display =
                tipoUsuario.value === '3' ? 'flex' : 'none';
        }

        tipoUsuario.addEventListener('change', toggleRefugio);
        toggleRefugio();
    }


    // --------------------------------------------------
    // FILTROS AJAX DE USUARIOS
    // --------------------------------------------------

    const formulario = document.getElementById('filtros-usuarios');
    const resultados = document.getElementById('resultados-usuarios');

    configurarFiltros(
        formulario,
        resultados,
        '/usuarios',
        crearTarjetaUsuario,
        'No se encontraron usuarios.',
        'No se pudieron cargar los usuarios.',
        false,
        'sin-resultados',
        'tarjetas-usuarios'
    );


    // --------------------------------------------------
    // CREACIÓN DE TARJETAS DE USUARIOS
    // --------------------------------------------------

    function crearTarjetaUsuario(usuario) {

        const tarjeta = document.createElement('article');
        tarjeta.classList.add('tarjeta-listado');

        // Fotografía

        const imagenContenedor = document.createElement('div');
        imagenContenedor.classList.add('imagen-contenedor');

        const imagen = document.createElement('img');
        const fotografia = (usuario.fotografia || '').trim();

        const fotoUsuario = fotografia
            ? (
                fotografia.startsWith('/')
                    ? fotografia
                    : '/uploads/usuarios/' +
                      fotografia.replace(/^\/+/, '')
            )
            : '/assets/img/UsuarioGenerico.png';

        imagen.src = fotoUsuario;
        imagen.alt = usuario.nombre_usuario;

        imagen.onerror = () => {
            imagen.onerror = null;
            imagen.src = '/assets/img/UsuarioGenerico.png';
        };

        imagenContenedor.appendChild(imagen);

        // Nombre de usuario

        const titulo = document.createElement('h2');
        titulo.classList.add('nombre');
        titulo.textContent = usuario.nombre_usuario;

        // Información

        const informacion = document.createElement('div');
        informacion.classList.add('usuario-info');

        const nombre = document.createElement('p');
        const etiquetaNombre = document.createElement('strong');
        etiquetaNombre.textContent = 'Nombre:';
        nombre.append(etiquetaNombre, ' ' + (usuario.nombre || ''));

        const apellidos = document.createElement('p');
        const etiquetaApellidos = document.createElement('strong');
        etiquetaApellidos.textContent = 'Apellidos:';
        apellidos.append(etiquetaApellidos, ' ' + (usuario.apellidos || ''));

        const email = document.createElement('p');
        const etiquetaEmail = document.createElement('strong');
        etiquetaEmail.textContent = 'Email:';
        email.append(etiquetaEmail, ' ' + (usuario.email || ''));

        informacion.append(nombre, apellidos, email);

        // Acciones

        const acciones = document.createElement('div');
        acciones.classList.add('acciones-usuario');

        const perfil = document.createElement('a');
        perfil.href = `/usuarios/${usuario.id_usuario}`;
        perfil.textContent = 'Ver perfil';

        acciones.appendChild(perfil);

        const idSesion = Number(resultados.dataset.idSesion);

        if (idSesion !== Number(usuario.id_usuario)) {

            const mensaje = document.createElement('a');
            mensaje.href = `/usuarios/${usuario.id_usuario}/mensajes/add`;
            mensaje.textContent = 'Mensaje';

            acciones.appendChild(mensaje);
        }

        tarjeta.append(
            imagenContenedor,
            titulo,
            informacion,
            acciones
        );

        return tarjeta;
    }


    // --------------------------------------------------
    // MODIFICACIÓN DE USUARIO
    // --------------------------------------------------

    const formularioUsuario = document.querySelector('form.usuario-card');

    if (formularioUsuario) {

        formularioUsuario.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioUsuario);

            const boton = formularioUsuario.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
            }

            try {

                const resultado = await realizarPeticion(
                    formularioUsuario.action,
                    {
                        method: 'POST',
                        body: parametros
                    }
                );

                if (!resultado.success) {
                    throw new Error(
                        resultado.error || 'No se pudo actualizar el usuario'
                    );
                }

                // Actualizar el título del perfil

                const titulo = formularioUsuario.querySelector('.usuario-info h1');

                if (titulo) {
                    titulo.textContent = resultado.nombre_usuario;
                }

                // Actualizar la fotografía

                const imagen = formularioUsuario.querySelector('.usuario-imagen img');

                if (imagen) {
                    imagen.src = resultado.fotografia
                        ? (
                            resultado.fotografia.startsWith('/')
                                ? resultado.fotografia
                                : '/uploads/usuarios/' +
                                  resultado.fotografia.replace(/^\/+/, '')
                        )
                        : '/assets/img/UsuarioGenerico.png';

                    imagen.onerror = () => {
                        imagen.onerror = null;
                        imagen.src = '/assets/img/UsuarioGenerico.png';
                    };
                }

                // Mostrar confirmación

                mostrarMensaje(
                    'success',
                    resultado.message || 'Usuario actualizado correctamente'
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
    // CREAR USUARIO
    // --------------------------------------------------

    const formularioCrear = document.getElementById('formulario-crear-usuario');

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
                        resultado.error || 'No se pudo crear el usuario'
                    ];

                    throw new Error(errores.join('\n'));
                }

                // Ir a la página indicada por el controlador

                window.location.assign(resultado.redirect);

            } catch (error) {

                console.error(error);
                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Guardar usuario';
                }
            }
        });
    }


    // --------------------------------------------------
    // ELIMINAR USUARIO
    // --------------------------------------------------

    const formularioEliminar = document.getElementById('formulario-eliminar-usuario');

    if (formularioEliminar) {

        formularioEliminar.addEventListener('submit', async (event) => {

            event.preventDefault();

            const confirmar = confirm(
                '¿Estás seguro de que quieres eliminar este usuario?'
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
                        resultado.error || 'No se pudo eliminar el usuario'
                    );
                }

                // Redirigir a /usuarios o /login según la respuesta

                window.location.assign(resultado.redirect);

            } catch (error) {

                console.error(error);
                mostrarMensaje('errors', error.message);

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Eliminar cuenta';
                }
            }
        });
    }

});