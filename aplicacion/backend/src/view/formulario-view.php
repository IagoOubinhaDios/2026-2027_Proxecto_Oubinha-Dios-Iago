
<?php

$tipo = $data['tipo'] ?? '';
$errores = $data['errores'] ?? [];
$refugios = $data['refugios'] ?? [];
$estados = $data['estados'] ?? [];
$enfermedades = $data['enfermedades'] ?? [];
$animal = $data['animal'] ?? null;
$usuarioRecibe = $data['usuario_recibe'] ?? null;

$campos = [];
$titulo = 'Formulario';
$action = '';
$boton = 'Guardar';

$esc = static function ($valor): string {
    return htmlspecialchars(
        (string) ($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

/*
 * Obtiene un dato de un objeto utilizando uno de sus getters.
 */
$obtener = static function ($objeto, array $metodos, $porDefecto = '') {
    if (!is_object($objeto)) {
        return $porDefecto;
    }

    foreach ($metodos as $metodo) {
        if (method_exists($objeto, $metodo)) {
            return $objeto->$metodo();
        }
    }

    return $porDefecto;
};

switch ($tipo) {

    /* =====================================
       AÑADIR ANIMAL
       ===================================== */

    case 'animal':
        $titulo = 'Añadir animal';
        $action = '/animales';
        $boton = 'Guardar animal';

        $volver = '/animales';

        $opcionesEstados = [];

        foreach ($estados as $estado) {
            $opcionesEstados[] = [
                'value' => $obtener(
                    $estado,
                    ['getIdEstado', 'getId']
                ),
                'label' => $obtener(
                    $estado,
                    ['getNombre', 'getNombreEstado']
                )
            ];
        }

        $opcionesRefugios = [];

        foreach ($refugios as $refugio) {
            $opcionesRefugios[] = [
                'value' => $obtener(
                    $refugio,
                    ['getIdRefugio', 'getId']
                ),
                'label' => $obtener(
                    $refugio,
                    ['getNombre', 'getNombreRefugio']
                )
            ];
        }

        $campos = [
            [
                'name' => 'nombre',
                'label' => 'Nombre',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'especie',
                'label' => 'Especie',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'raza',
                'label' => 'Raza',
                'type' => 'text'
            ],
            [
                'name' => 'sexo',
                'label' => 'Sexo',
                'type' => 'select',
                'required' => true,
                'placeholder' => 'Selecciona el sexo',
                'options' => [
                    ['value' => 'Macho', 'label' => 'Macho'],
                    ['value' => 'Hembra', 'label' => 'Hembra']
                ]
            ],
            [
                'name' => 'edad',
                'label' => 'Edad',
                'type' => 'number',
                'min' => 0
            ],
            [
                'name' => 'tamano',
                'label' => 'Tamaño',
                'type' => 'text'
            ],
            [
                'name' => 'peso',
                'label' => 'Peso (kg)',
                'type' => 'number',
                'min' => 0,
                'step' => '0.1'
            ],
            [
                'name' => 'descripcion',
                'label' => 'Descripción',
                'type' => 'textarea'
            ],
            [
                'name' => 'fotografia',
                'label' => 'Fotografía',
                'type' => 'file',
                'accept' => 'image/*'
            ],
            [
                'name' => 'id_estado',
                'label' => 'Estado',
                'type' => 'select',
                'required' => true,
                'placeholder' => 'Selecciona el estado',
                'options' => $opcionesEstados
            ]
        ];

        /*
         * Si el controlador permite seleccionar el refugio,
         * se añade el desplegable.
         *
         * Para cuentas de refugio, el controlador debe pasar
         * id_refugio y evitar que se pueda seleccionar otro.
         */
        if (isset($data['id_refugio'])) {
            $campos[] = [
                'name' => 'id_refugio',
                'label' => 'Refugio',
                'type' => 'select',
                'required' => true,
                'value' => $data['id_refugio'],
                'disabled' => true,
                'options' => array_values(
                    array_filter(
                        $opcionesRefugios,
                        fn($opcion) =>
                            (int) $opcion['value'] === (int) $data['id_refugio']
                    )
                )
            ];

            $campos[] = [
                'name' => 'id_refugio',
                'type' => 'hidden',
                'value' => $data['id_refugio']
            ];

        } elseif (!empty($opcionesRefugios)) {
            $campos[] = [
                'name' => 'id_refugio',
                'label' => 'Refugio',
                'type' => 'select',
                'required' => true,
                'placeholder' => 'Selecciona un refugio',
                'options' => $opcionesRefugios
            ];
        }

        break;

    /* =====================================
       SOLICITAR ADOPCIÓN
       ===================================== */

    case 'adopcion':
        $titulo = 'Solicitar adopción';
        $action = '/adopciones';
        $boton = 'Enviar solicitud';

        $idAnimal = $data['id_animal'] ??
            $obtener($animal, ['getIdAnimal', 'getId']);

        
        $volver = '/animales/' . rawurlencode((string) $idAnimal);

        $campos = [
            [
                'name' => 'id_animal',
                'type' => 'hidden',
                'value' => $idAnimal
            ],
            [
                'name' => 'mensaje',
                'label' => '¿Por qué quieres adoptar a este animal?',
                'type' => 'textarea',
                'required' => true
            ],
            [
                'name' => 'nombre',
                'label' => 'Nombre',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'apellidos',
                'label' => 'Apellidos',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'email',
                'label' => 'Correo electrónico',
                'type' => 'email',
                'required' => true
            ],
            [
                'name' => 'telefono',
                'label' => 'Teléfono',
                'type' => 'tel',
                'required' => true
            ],
            [
                'name' => 'direccion',
                'label' => 'Dirección',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'codigo_postal',
                'label' => 'Código postal',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'fecha',
                'label' => 'Fecha dy hora',
                'type' => 'datetime-local'
            ]
        ];

        break;

    /* =====================================
       AÑADIR ENFERMEDAD A UN ANIMAL
       ===================================== */

    case 'enfermedades_animal':
        $idAnimal = $data['id_animal'] ??
            $obtener($animal, ['getIdAnimal', 'getId']);

        $titulo = 'Añadir enfermedad al animal';
        $action = '/animales/' . rawurlencode((string) $idAnimal)
            . '/enfermedades';
        $boton = 'Guardar enfermedad';
        $volver = '/animales/' . rawurlencode((string) $idAnimal)
            . '/enfermedades';

        $opcionesEnfermedades = [];

        foreach ($enfermedades as $enfermedad) {
            $opcionesEnfermedades[] = [
                'value' => $obtener(
                    $enfermedad,
                    ['getIdEnfermedad', 'getId']
                ),
                'label' => $obtener(
                    $enfermedad,
                    ['getNombre', 'getNombreEnfermedad']
                )
            ];
        }

        $campos = [
            [
                'name' => 'id_enfermedad',
                'label' => 'Enfermedad',
                'type' => 'select',
                'required' => true,
                'placeholder' => 'Selecciona una enfermedad',
                'options' => $opcionesEnfermedades
            ],
            [
                'name' => 'estado',
                'label' => 'Estado',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'observaciones',
                'label' => 'Observaciones',
                'type' => 'textarea'
            ]
        ];

        break;

    /* =====================================
       AÑADIR COMENTARIO
       ===================================== */

    case 'comentario':
        $idAnimal = $data['id_animal'] ??
            $obtener($animal, ['getIdAnimal', 'getId']);

        $titulo = 'Añadir comentario';
        $action = '/animales/' . rawurlencode((string) $idAnimal)
            . '/comentarios';
        $boton = 'Publicar comentario';
        $volver = '/animales/' . rawurlencode((string) $idAnimal)
            . '/comentarios';

        $campos = [
            [
                'name' => 'contenido',
                'label' => 'Comentario',
                'type' => 'textarea',
                'required' => true
            ],
            [
                'name' => 'puntuacion',
                'label' => 'Valoración (1-5)',
                'type' => 'number',
                'required' => true,
                'min' => 1,
                'max' => 5,
                'step' => 1
            ]
        ];

        break;

    /* =====================================
       AÑADIR ENFERMEDAD
       ===================================== */

    case 'enfermedad':
        $titulo = 'Añadir enfermedad';
        $action = '/enfermedades';
        $boton = 'Guardar enfermedad';
        $volver = '/enfermedades';

        $campos = [
            [
                'name' => 'nombre',
                'label' => 'Nombre',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'descripcion',
                'label' => 'Descripción',
                'type' => 'textarea'
            ],
            [
                'name' => 'tratamiento',
                'label' => 'Tratamiento',
                'type' => 'textarea'
            ],
            [
                'name' => 'contagiosa',
                'label' => '¿Es contagiosa?',
                'type' => 'select',
                'required' => true,
                'options' => [
                    ['value' => '1', 'label' => 'Sí'],
                    ['value' => '0', 'label' => 'No']
                ]
            ]
        ];

        break;

    /* =====================================
       ENVIAR MENSAJE
       ===================================== */

    case 'mensaje':
        $idDestinatario = $data['id_usuario_recibe'] ??
            $obtener($usuarioRecibe, ['getIdUsuario', 'getId']);

        $titulo = 'Enviar mensaje';
        $action = '/usuarios/' . rawurlencode((string) $idDestinatario) . '/mensajes/add';
        $boton = 'Enviar mensaje';

        $campos = [
            [
                'name' => 'contenido',
                'label' => 'Mensaje',
                'type' => 'textarea',
                'required' => true
            ]
        ];

        break;

    /* =====================================
       AÑADIR REFUGIO
       ===================================== */

    case 'refugio':
        $titulo = 'Añadir refugio';
        $action = '/refugios';
        $boton = 'Guardar refugio';
        $volver = '/refugios';

        $campos = [
            [
                'name' => 'nombre',
                'label' => 'Nombre del refugio',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'descripcion',
                'label' => 'Descripción',
                'type' => 'textarea'
            ],
            [
                'name' => 'email',
                'label' => 'Correo electrónico',
                'type' => 'email',
                'required' => true
            ],
            [
                'name' => 'telefono',
                'label' => 'Teléfono',
                'type' => 'tel'
            ],
            [
                'name' => 'direccion',
                'label' => 'Dirección',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'ciudad',
                'label' => 'Ciudad',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'provincia',
                'label' => 'Provincia',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'comunidad_autonoma',
                'label' => 'Comunidad autónoma',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'fotografia',
                'label' => 'Fotografía',
                'type' => 'file',
                'accept' => 'image/*'
            ]
        ];

        break;

    /* =====================================
       AÑADIR USUARIO
       ===================================== */

    case 'usuario':
        $titulo = 'Añadir usuario';
        $action = '/usuarios';
        $boton = 'Guardar usuario';
        $volver = '/login';

        $opcionesRefugios = [];

        foreach ($refugios as $refugio) {
            $opcionesRefugios[] = [
                'value' => $obtener(
                    $refugio,
                    ['getIdRefugio', 'getId']
                ),
                'label' => $obtener(
                    $refugio,
                    ['getNombre', 'getNombreRefugio']
                )
            ];
        }

        $campos = [
            [
                'name' => 'nombre_usuario',
                'label' => 'Nombre de usuario',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'nombre',
                'label' => 'Nombre',
                'type' => 'text',
                'required' => true
            ],
            [
                'name' => 'apellidos',
                'label' => 'Apellidos',
                'type' => 'text',
                'required' => false
            ],
            [
                'name' => 'email',
                'label' => 'Correo electrónico',
                'type' => 'email',
                'required' => true
            ],
            [
                'name' => 'contrasena',
                'label' => 'Contraseña',
                'type' => 'password',
                'required' => true
            ],
            [
                'name' => 'telefono',
                'label' => 'Teléfono',
                'type' => 'tel'
            ],
            [
                'name' => 'ubicacion',
                'label' => 'Ubicación',
                'type' => 'text'
            ],
            [
                'name' => 'id_tipo',
                'label' => 'Tipo de usuario',
                'type' => 'select',
                'required' => true,
                'options' => [
                    ['value' => '2', 'label' => 'Usuario'],
                    ['value' => '3', 'label' => 'Refugio']
                ]
            ],
            [
                'name' => 'fotografia',
                'label' => 'Fotografía',
                'type' => 'file',
                'accept' => 'image/*'
            ]
        ];

        if (!empty($opcionesRefugios)) {
            $campos[] = [
                'name' => 'id_refugio',
                'label' => 'Refugio asociado',
                'type' => 'select',
                'options' => $opcionesRefugios,
                'placeholder' => 'Selecciona un refugio',
                'id' => 'id_refugio',
                'container_id' => 'campo-refugio'
            ];
        }

        break;

    default:
        http_response_code(404);
        exit('Tipo de formulario no válido.');
}

$titulo = $data['titulo'] ?? $titulo;
$action = $data['action'] ?? $action;
$boton = $data['boton'] ?? $boton;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $esc($titulo) ?></title>

    <link rel="stylesheet" href="/css/fuentes.css">
    <link rel="stylesheet" href="/css/variables.css">
    <link rel="stylesheet" href="/css/layout.css">
    <link rel="stylesheet" href="/css/general.css">
    <link rel="stylesheet" href="/css/formulario.css">
    <link rel="stylesheet" href="/css/mensajes.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>

<body>

    <?php if ($tipo === 'usuario'): ?>
        <header class="cabecera"></header>
    <?php else: ?>
        <?php include __DIR__ . '/componentes/header.php'; ?>
    <?php endif; ?>

    <main class="contenedor">

        <div class="cabecera-formulario">
            <h1 class="titulo-pagina">
                <?= $esc($titulo) ?>
            </h1>
        </div>

        <?php include __DIR__ . '/componentes/informacion.php'; ?>

        <?php if ($animal !== null): ?>

            <?php
            $nombreAnimal = $obtener(
                $animal,
                ['getNombre'],
                'Animal'
            );

            $fotoAnimal = $obtener(
                $animal,
                ['getFotografia']
            );

            $rutaLogo = '/assets/img/LogoPawtnersFurever2.png';

            $rutaImagen = !empty($fotoAnimal)
                ? '/uploads/animales/' . basename((string) $fotoAnimal)
                : $rutaLogo;
            ?>

            <section class="tarjeta-animal">

                <div class="imagen-animal-contenedor">
                    <img
                        class="imagen-animal"
                        src="<?= $esc($rutaImagen) ?>"
                        alt="<?= $esc($nombreAnimal) ?>"
                        onerror="this.onerror=null; this.src='<?= $esc($rutaLogo) ?>';"
                    >
                </div>

                <div class="info-animal">
                    <h2 class="nombre-animal">
                        <?= $esc($nombreAnimal) ?>
                    </h2>
                </div>

            </section>

        <?php endif; ?>

        <form
            id="formulario-crear-<?= $esc($tipo) ?>"
            class="formulario"
            action="<?= $esc($action) ?>"
            method="POST"
            enctype="multipart/form-data"
        >

            <?php foreach ($campos as $campo): ?>

                <?php
                if (!is_array($campo) || empty($campo['name'])) {
                    continue;
                }

                $nombre = $campo['name'];
                $etiqueta = $campo['label'] ?? $nombre;
                $tipoCampo = $campo['type'] ?? 'text';
                $valor = $campo['value'] ?? '';
                $obligatorio = !empty($campo['required']);
                $opciones = $campo['options'] ?? [];
                $id = $campo['id'] ?? $nombre;

                if ($tipoCampo === 'hidden'):
                ?>

                    <input
                        type="hidden"
                        name="<?= $esc($nombre) ?>"
                        value="<?= $esc($valor) ?>"
                    >

                    <?php continue; ?>

                <?php endif; ?>

                <div
                    class="grupo-formulario"
                    <?php if (!empty($campo['container_id'])): ?>
                        id="<?= $esc($campo['container_id']) ?>"
                        style="display: none;"
                    <?php endif; ?>
                >

                    <label for="<?= $esc($id) ?>">
                        <?= $esc($etiqueta) ?>

                        <?php if ($obligatorio): ?>
                            <span aria-hidden="true">*</span>
                        <?php endif; ?>
                    </label>

                    <?php if ($tipoCampo === 'textarea'): ?>

                        <textarea
                            class="textarea"
                            id="<?= $esc($id) ?>"
                            name="<?= $esc($nombre) ?>"
                            <?php if ($obligatorio): ?>required<?php endif; ?>
                        ><?= $esc($valor) ?></textarea>

                    <?php elseif ($tipoCampo === 'select'): ?>

                        <select
                            class="select"
                            id="<?= $esc($id) ?>"
                            name="<?= $esc($nombre) ?>"
                            <?php if ($obligatorio): ?>required<?php endif; ?>
                            <?php if (!empty($campo['disabled'])): ?>disabled<?php endif; ?>
                        >

                            <?php if (!empty($campo['placeholder'])): ?>
                                <option value="">
                                    <?= $esc($campo['placeholder']) ?>
                                </option>
                            <?php endif; ?>

                            <?php foreach ($opciones as $opcion): ?>

                                <option
                                    value="<?= $esc($opcion['value'] ?? '') ?>"
                                    <?= (string) $valor === (string) ($opcion['value'] ?? '') ? 'selected' : '' ?>
                                >
                                    <?= $esc($opcion['label'] ?? '') ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    <?php else: ?>

                        <input
                            class="input"
                            type="<?= $esc($tipoCampo) ?>"
                            id="<?= $esc($id) ?>"
                            name="<?= $esc($nombre) ?>"
                            <?php if ($tipoCampo !== 'file'): ?>
                                value="<?= $esc($valor) ?>"
                            <?php endif; ?>
                            <?php if ($obligatorio): ?>required<?php endif; ?>
                            <?php if (isset($campo['min'])): ?>
                                min="<?= $esc($campo['min']) ?>"
                            <?php endif; ?>
                            <?php if (isset($campo['max'])): ?>
                                max="<?= $esc($campo['max']) ?>"
                            <?php endif; ?>
                            <?php if (isset($campo['step'])): ?>
                                step="<?= $esc($campo['step']) ?>"
                            <?php endif; ?>
                            <?php if (!empty($campo['accept'])): ?>
                                accept="<?= $esc($campo['accept']) ?>"
                            <?php endif; ?>
                        >

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

            <div class="contenedor-boton">

                <button class="boton boton-primario" type="submit">
                    <?= $esc($boton) ?>
                </button>

            </div>

            <?php if (!empty($volver)): ?>

                <a href="<?= $esc($volver) ?>" class="boton boton-secundario">
                    Volver
                </a>

            <?php endif; ?>

        </form>

    </main>

    <script src="/js/funciones.js"></script>

    <?php if ($tipo !== 'mensaje'): ?>
        <script src="/js/<?= $esc($tipo) ?>.js"></script>
    <?php endif; ?>

    <?php include __DIR__ . '/componentes/footer.php'; ?>

</body>
</html>