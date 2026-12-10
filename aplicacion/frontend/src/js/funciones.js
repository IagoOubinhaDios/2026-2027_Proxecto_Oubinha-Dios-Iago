// --------------------------------------------------
// MOSTRAR MENSAJES
// --------------------------------------------------

let redirigiendoPorSesionCaducada = false;

function mostrarMensaje(tipo, texto) {

    if (redirigiendoPorSesionCaducada) {
        return;
    }

    const contenedor = document.getElementById('mensajes-pagina');

    if (!contenedor) {
        console.error('No se encontró el contenedor de mensajes');
        return;
    }

    contenedor.innerHTML = '';

    const mensaje = document.createElement('div');
    mensaje.classList.add(tipo);
    mensaje.setAttribute('aria-live', 'polite');
    mensaje.textContent = texto;

    contenedor.appendChild(mensaje);
}

// --------------------------------------------------
// PETICIONES AJAX
// --------------------------------------------------

async function realizarPeticion(url, opciones = {}) {

    const metodo = (opciones.method || 'GET').toUpperCase();

    const configuracion = {
        ...opciones,
        method: metodo,
        headers: {
            ...opciones.headers,
            'Accept': 'application/json'
        }
    };

    // Añadir ajax=1 a la URL en GET y DELETE

    if (metodo === 'GET' || metodo === 'DELETE') {

        const direccion = new URL(url, window.location.origin);

        direccion.searchParams.set('ajax', '1');

        url = direccion.toString();

    }

    // Añadir ajax=1 al cuerpo en POST y otros métodos

    else if (configuracion.body instanceof FormData) {

        configuracion.body.set('ajax', '1');

    }

    // Declarar resultado antes de utilizarlo.

    let resultado = null;

    const respuesta = await fetch(url, configuracion);

    try {

        resultado = await respuesta.json();

    } catch (error) {

        if (respuesta.status === 401) {
            window.location.href = '/login';
            return null;
        }

        throw new Error('El servidor no devolvió una respuesta JSON válida');

    }

    // Sesión caducada.

    if (respuesta.status === 401) {
        redirigiendoPorSesionCaducada = true;

        window.location.href = resultado.redirect || '/login';

        return {
            success: false,
            error: resultado.error || 'Tu sesión ha caducado.',
            sessionExpired: true
        };
    }

    if (!respuesta.ok) {

        const error = new Error(
            resultado.error || 'Error al realizar la petición'
        );

        error.errors = resultado.errors || [];

        throw error;

    }

    return resultado;
}

// --------------------------------------------------
// FILTROS DE LISTADO
// --------------------------------------------------

function configurarFiltros(
    formulario,
    resultados,
    url,
    crearTarjeta,
    mensajeVacio,
    mensajeError,
    reiniciarAlLimpiar = false,
    claseMensajeVacio = 'mensaje-vacio',
    clasesTarjetas = 'tarjetas-grid'
) {
    if (!formulario || !resultados) {
        return;
    }

    formulario.addEventListener('submit', async (event) => {
        event.preventDefault();

        const parametros = new URLSearchParams(
            new FormData(formulario)
        );

        try {
            const datos = await realizarPeticion(
                url + '?' + parametros.toString()
            );

            if (!Array.isArray(datos)) {
                throw new Error(mensajeError);
            }

            if (datos.length === 0) {
                resultados.innerHTML =
                    `<p class="${claseMensajeVacio}">${mensajeVacio}</p>`;
                return;
            }

            resultados.innerHTML = `<div class="${clasesTarjetas}"></div>`;

            const contenedor = resultados.firstElementChild;

            datos.forEach(dato => {
                contenedor.appendChild(crearTarjeta(dato));
            });

        } catch (error) {
            console.error(error);
            mostrarMensaje('errors', mensajeError);
        }
    });

    if (reiniciarAlLimpiar) {
        formulario.addEventListener('reset', () => {
            setTimeout(() => formulario.requestSubmit(), 0);
        });
    }
}