<?php

use model\UsuarioModel;

$tipo = $data['tipo'] ?? '';

$tipoUsuario = isset($_SESSION['usuario']['tipo'])
    ? (int) $_SESSION['usuario']['tipo']
    : null;

if (
    in_array($tipo, ['adopciones', 'enfermedades', 'enfermedades_animal'], true)
    && ($tipoUsuario === null || $tipoUsuario === 2)
) {
    header('Location: /animales');
    exit();
}

if (
    $tipo === 'favoritos'
    && ($tipoUsuario === null || $tipoUsuario === 3)
) {
    header('Location: /animales');
    exit();
}

if ($tipo === 'usuarios' && $tipoUsuario !== 1) {
    header('Location: /animales');
    exit();
}

$animales = $data['animales'] ?? [];
$refugios = $data['refugios'] ?? [];
$estados = $data['estados'] ?? [];
$adopciones = $data['adopciones'] ?? [];
$comentarios = $data['comentarios'] ?? [];
$enfermedades = $data['enfermedades'] ?? [];
$animal = $data['animal'] ?? null;
$usuarios = $data['usuarios'] ?? [];
$mensajes = $data['mensajes'] ?? [];

$titulos = [
    'adopciones' => 'Lista de adopciones',
    'animales' => 'Animales',
    'comentarios' => 'Comentarios',
    'enfermedades_animal' => 'Enfermedades del animal',
    'enfermedades' => 'Enfermedades',
    'favoritos' => 'Mis favoritos',
    'mensajes' => 'Mensajes recibidos',
    'refugios' => 'Refugios',
    'usuarios' => 'Usuarios'
];

$titulo = $titulos[$tipo] ?? 'Listado';

/*
|--------------------------------------------------------------------------
| Funciones auxiliares
|--------------------------------------------------------------------------
*/

$esc = static function ($valor): string {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
};



$foto = static function ($fotografia, $tipoFoto): string {
    $fotografia = trim((string) ($fotografia ?? ''));

    $fotoPredeterminada = $tipoFoto === 'animales'
        ? '/view/img/LogoPawtnersFurever2.png'
        : '/view/img/Refugio.png';

    if ($fotografia === '') {
        return $fotoPredeterminada;
    }

    $nombreArchivo = basename($fotografia);

    $rutaRelativa = 'uploads/' . $tipoFoto . '/' . $nombreArchivo;

    $rutaFisica = dirname(__DIR__) . '/' . $rutaRelativa;

    if (is_file($rutaFisica)) {
        return '/' . $rutaRelativa;
    }

    return $fotoPredeterminada;
};



$campoUsuario = static function ($usuario, string $clave, string $metodo, $porDefecto = '') {
    if (is_array($usuario)) {
        return $usuario[$clave] ?? $porDefecto;
    }

    if (is_object($usuario) && method_exists($usuario, $metodo)) {
        return $usuario->$metodo();
    }

    return $porDefecto;
};

$claseTarjetas = in_array($tipo, ['mensajes'], true)
    ? 'tarjetas-grid tarjetas-mensajes'
    : ($tipo === 'usuarios' ? 'tarjetas-usuarios' : 'tarjetas-grid');

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $esc($titulo) ?>
    </title>

    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/layout.css">
    <link rel="stylesheet" href="/view/css/general.css">
    <link rel="stylesheet" href="/view/css/listado.css">
    <link rel="stylesheet" href="/view/css/informacion.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body>

    <?php include_once 'view/componentes/header.php'; ?>

    <main class="listado">

        <div class="cabecera-listado">
            <h1 class="titulo-pagina">
                <?php
                if ($tipo === 'comentarios' && is_object($animal)) {
                    echo 'Comentarios de ' . $esc($animal->getNombre());
                } elseif ($tipo === 'enfermedades_animal' && is_object($animal)) {
                    echo 'Enfermedades de ' . $esc($animal->getNombre());
                } else {
                    echo $esc($titulo);
                }
                ?>
            </h1>
        </div>

        <?php include 'view/componentes/informacion.php'; ?>

        <?php
        switch ($tipo) {

            /*
            |--------------------------------------------------------------------------
            | ADOPCIONES
            |--------------------------------------------------------------------------
            */

            case 'adopciones':
                ?>

                <?php if (empty($adopciones)): ?>

                    <p class="mensaje-vacio">
                        No hay solicitudes de adopción registradas.
                    </p>

                <?php else: ?>

                    <div class="tarjetas-grid">

                        <?php foreach ($adopciones as $row): ?>

                            <article class="tarjeta-listado"
                                onclick="window.location.href='/adopciones/<?= (int) $row['id_adopcion'] ?>'">

                                <div class="imagen-contenedor">
                                    <img src="<?= $esc($foto($row['fotografia'] ?? null, 'animales')) ?>"
                                        alt="<?= $esc($row['animal_nombre'] ?? 'Animal') ?>">
                                </div>

                                <h2 class="nombre">
                                    <?= $esc($row['animal_nombre'] ?? 'Animal') ?>
                                </h2>

                                <p class="detalle">
                                    <?= $esc($row['especie'] ?? '') ?>
                                    <?php if (!empty($row['raza'])): ?>
                                        -
                                        <?= $esc($row['raza']) ?>
                                    <?php endif; ?>
                                </p>

                                <p class="detalle">
                                    <strong>Solicitante:</strong>
                                    <?= $esc($row['nombre'] ?? '') ?>
                                    <?= $esc($row['apellidos'] ?? '') ?>
                                </p>

                                <p class="detalle">
                                    <strong>Estado:</strong>
                                    <?php
                                    $idEstado = (int) ($row['id_estado'] ?? 0);
                                    $indiceEstado = $idEstado - 1;

                                    if (
                                        $idEstado > 0
                                        && isset($estados[$indiceEstado])
                                    ) {
                                        echo $esc($estados[$indiceEstado]->getNombre());
                                    } else {
                                        echo 'Ver detalles';
                                    }
                                    ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <div class="enlaces">
                    <a href="/animales">Volver a animales</a>
                </div>

                <?php
                break;

            /*
            |--------------------------------------------------------------------------
            | ANIMALES
            |--------------------------------------------------------------------------
            */

            case 'animales':
                ?>

                <form action="/animales" method="GET" class="formulario-filtros">

                    <div class="campo-filtro">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="<?= $esc($_GET['nombre'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="especie">Especie</label>
                        <input type="text" id="especie" name="especie" value="<?= $esc($_GET['especie'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="raza">Raza</label>
                        <input type="text" id="raza" name="raza" value="<?= $esc($_GET['raza'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="sexo">Sexo</label>
                        <select id="sexo" name="sexo">
                            <option value="">Todos</option>
                            <option value="macho" <?= ($_GET['sexo'] ?? '') === 'macho' ? 'selected' : '' ?>>
                                Macho
                            </option>
                            <option value="hembra" <?= ($_GET['sexo'] ?? '') === 'hembra' ? 'selected' : '' ?>>
                                Hembra
                            </option>
                        </select>
                    </div>

                    <div class="campo-filtro">
                        <label for="edad_min">Edad mínima</label>
                        <input type="number" id="edad_min" name="edad_min" min="0" value="<?= $esc($_GET['edad_min'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="edad_max">Edad máxima</label>
                        <input type="number" id="edad_max" name="edad_max" min="0" value="<?= $esc($_GET['edad_max'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="tamano_min">Tamaño mínimo</label>
                        <input type="number" id="tamano_min" name="tamano_min" min="0" step="any"
                            value="<?= $esc($_GET['tamano_min'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="tamano_max">Tamaño máximo</label>
                        <input type="number" id="tamano_max" name="tamano_max" min="0" step="any"
                            value="<?= $esc($_GET['tamano_max'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="peso_min">Peso mínimo</label>
                        <input type="number" id="peso_min" name="peso_min" min="0" step="any"
                            value="<?= $esc($_GET['peso_min'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="peso_max">Peso máximo</label>
                        <input type="number" id="peso_max" name="peso_max" min="0" step="any"
                            value="<?= $esc($_GET['peso_max'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="id_estado">Estado</label>
                        <select id="id_estado" name="id_estado">
                            <option value="">Todos</option>

                            <?php foreach ($estados as $estado): ?>
                                <option value="<?= (int) $estado->getIdEstado() ?>" <?= (string) ($_GET['id_estado'] ?? '') === (string) $estado->getIdEstado() ? 'selected' : '' ?>>
                                    <?= $esc($estado->getNombre()) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="campo-filtro">
                        <label for="id_refugio">Refugio</label>
                        <select id="id_refugio" name="id_refugio">
                            <option value="">Todos</option>

                            <?php foreach ($refugios as $refugio): ?>
                                <option value="<?= (int) $refugio->getIdRefugio() ?>" <?= (string) ($_GET['id_refugio'] ?? '') === (string) $refugio->getIdRefugio() ? 'selected' : '' ?>>
                                    <?= $esc($refugio->getNombre()) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <button type="submit">Filtrar</button>

                </form>

                <?php if (empty($animales)): ?>

                    <p class="mensaje-vacio">
                        No hay animales con esos filtros.
                    </p>

                <?php else: ?>

                    <div class="tarjetas-grid">

                        <?php foreach ($animales as $row): ?>

                            <article class="tarjeta-listado"
                                onclick="window.location.href='/animales/<?= (int) $row->getIdAnimal() ?>'">

                                <div class="imagen-contenedor">
                                    <img src="<?= $esc($foto($row->getFotografia(), 'animales')) ?>"
                                        alt="<?= $esc($row->getNombre()) ?>">
                                </div>

                                <h2 class="nombre">
                                    <?= $esc($row->getNombre()) ?>
                                </h2>

                                <p class="detalle">
                                    <?= $esc($row->getEspecie()) ?>
                                    <?php if ($row->getRaza()): ?>
                                        -
                                        <?= $esc($row->getRaza()) ?>
                                    <?php endif; ?>
                                </p>

                                <p class="detalle">
                                    Edad:
                                    <?= $esc($row->getEdad()) ?>
                                </p>

                                <p class="detalle">
                                    Sexo:
                                    <?= $esc($row->getSexo()) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <?php if (in_array($tipoUsuario, [1, 3], true)): ?>
                    <div class="enlaces">
                        <a href="/animales/add">Añadir animal</a>
                    </div>
                <?php endif; ?>

                <?php
                break;

            /*
            |--------------------------------------------------------------------------
            | COMENTARIOS DE UN ANIMAL
            |--------------------------------------------------------------------------
            */

            case 'comentarios':
                ?>

                <?php if (is_object($animal)): ?>

                    <div style="text-align: center; margin-bottom: 2rem;">
                        <img src="<?= $esc($foto($animal->getFotografia(), 'animales')) ?>" alt="<?= $esc($animal->getNombre()) ?>"
                            style="width: 100%; max-width: 260px; max-height: 220px; object-fit: cover; border-radius: 12px;">
                    </div>

                <?php endif; ?>

                <?php if (empty($comentarios)): ?>

                    <p class="mensaje-vacio">
                        No hay comentarios registrados.
                    </p>

                <?php else: ?>

                    <div class="tarjetas-grid tarjetas-mensajes">

                        <?php foreach ($comentarios as $row): ?>

                            <?php
                            $usuarioComentario = UsuarioModel::getById(
                                (int) $row->getIdUsuario()
                            );

                            $nombreUsuario = $usuarioComentario
                                ? $usuarioComentario->getNombreUsuario()
                                : 'Usuario desconocido';
                            ?>

                            <article class="tarjeta-listado"
                                onclick="window.location.href='/animales/<?= (int) $row->getIdAnimal() ?>/comentarios/<?= (int) $row->getIdComentario() ?>'">

                                <p class="detalle">
                                    <strong>Usuario:</strong>
                                    <?= $esc($nombreUsuario) ?>
                                </p>

                                <p class="detalle">
                                    <strong>Puntuación:</strong>
                                    <?= $esc($row->getPuntuacion() ?? 'Sin puntuación') ?>
                                </p>

                                <p class="detalle">
                                    <?= nl2br($esc($row->getContenido())) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <div class="enlaces">

                    <?php if ($tipoUsuario !== 3): ?>
                        <a href="/animales/<?= (int) $animal->getIdAnimal() ?>/comentarios/add">
                            Añadir comentario
                        </a>
                    <?php endif; ?>

                    <a href="/animales/<?= (int) $animal->getIdAnimal() ?>">
                        Volver al animal
                    </a>

                </div>

                <?php
                break;

            /*
            |--------------------------------------------------------------------------
            | ENFERMEDADES ASOCIADAS A UN ANIMAL
            |--------------------------------------------------------------------------
            */

            case 'enfermedades_animal':
                ?>

                <?php if (empty($enfermedades)): ?>

                    <p class="mensaje-vacio">
                        <?= $esc(is_object($animal) ? $animal->getNombre() : 'Este animal') ?>
                        no tiene enfermedades registradas ahora mismo.
                    </p>

                <?php else: ?>

                    <div class="tarjetas-grid">

                        <?php foreach ($enfermedades as $row): ?>

                            <article class="tarjeta-listado sin-imagen">

                                <h2 class="nombre">
                                    <?= $esc($row->getNombre()) ?>
                                </h2>

                                <p class="detalle">
                                    <?= $esc($row->getDescripcion()) ?>
                                </p>

                                <p class="detalle">
                                    <strong>Tratamiento:</strong>
                                    <?= $esc($row->getTratamiento() ?: 'Sin tratamiento') ?>
                                </p>

                                <p class="detalle">
                                    <strong>Contagiosa:</strong>
                                    <?= $row->isContagiosa() ? 'Sí' : 'No' ?>
                                </p>

                                <form
                                    action="/animales/<?= (int) $animal->getIdAnimal() ?>/enfermedades/<?= (int) $row->getIdEnfermedad() ?>"
                                    method="POST" class="formulario-accion" onsubmit="return confirm('¿Quitar enfermedad?')">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="boton-ver">
                                        Quitar
                                    </button>
                                </form>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <div class="enlaces">
                    <a href="/animales/<?= (int) $animal->getIdAnimal() ?>/enfermedades/add">
                        Añadir enfermedad
                    </a>

                    <a href="/animales/<?= (int) $animal->getIdAnimal() ?>">
                        Volver al animal
                    </a>
                </div>

                <?php
                break;

            /*
            |--------------------------------------------------------------------------
            | LISTADO GENERAL DE ENFERMEDADES
            |--------------------------------------------------------------------------
            */

            case 'enfermedades':
                ?>

                <form action="/enfermedades" method="GET" class="formulario-filtros">

                    <input type="hidden" name="controller" value="EnfermedadController">
                    <input type="hidden" name="action" value="index">

                    <div class="campo-filtro">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="<?= $esc($_GET['nombre'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="tratamiento">Tratamiento</label>
                        <input type="text" id="tratamiento" name="tratamiento" value="<?= $esc($_GET['tratamiento'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="contagiosa">Contagiosa</label>
                        <select id="contagiosa" name="contagiosa">
                            <option value="">Todas</option>
                            <option value="1" <?= ($_GET['contagiosa'] ?? '') === '1' ? 'selected' : '' ?>>
                                Sí
                            </option>
                            <option value="0" <?= ($_GET['contagiosa'] ?? '') === '0' ? 'selected' : '' ?>>
                                No
                            </option>
                        </select>
                    </div>

                    <button type="submit">Filtrar</button>

                </form>

                <?php if (empty($enfermedades)): ?>

                    <p class="mensaje-vacio">
                        No hay enfermedades con esos filtros.
                    </p>

                <?php else: ?>

                    <div class="tarjetas-grid">

                        <?php foreach ($enfermedades as $row): ?>

                            <article class="tarjeta-listado sin-imagen"
                                onclick="window.location.href='/enfermedades/<?= (int) $row->getIdEnfermedad() ?>'">

                                <h2 class="nombre">
                                    <?= $esc($row->getNombre()) ?>
                                </h2>

                                <p class="detalle">
                                    <?= $esc($row->getDescripcion()) ?>
                                </p>

                                <p class="detalle">
                                    <strong>Tratamiento:</strong>
                                    <?= $esc($row->getTratamiento() ?: 'Sin tratamiento') ?>
                                </p>

                                <p class="detalle">
                                    <strong>Contagiosa:</strong>
                                    <?= $row->isContagiosa() ? 'Sí' : 'No' ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <div class="enlaces">
                    <a href="/enfermedades/add">Añadir enfermedad</a>
                </div>

                <?php
                break;

            /*
            |--------------------------------------------------------------------------
            | FAVORITOS
            |--------------------------------------------------------------------------
            */

            case 'favoritos':
                ?>

                <?php if (empty($animales)): ?>

                    <p class="mensaje-vacio">
                        No tienes animales favoritos todavía.
                    </p>

                <?php else: ?>

                    <div class="tarjetas-grid">

                        <?php foreach ($animales as $row): ?>

                            <article class="tarjeta-listado"
                                onclick="window.location.href='/animales/<?= (int) $row->getIdAnimal() ?>'">

                                <div class="imagen-contenedor">
                                    <img src="<?= $esc($foto($row->getFotografia(), 'animales')) ?>"
                                        alt="<?= $esc($row->getNombre()) ?>">
                                </div>

                                <h2 class="nombre">
                                    <?= $esc($row->getNombre()) ?>
                                </h2>

                                <p class="detalle">
                                    <?= $esc($row->getEspecie()) ?>
                                    <?php if ($row->getRaza()): ?>
                                        -
                                        <?= $esc($row->getRaza()) ?>
                                    <?php endif; ?>
                                </p>

                                <p class="detalle">
                                    <strong>Edad:</strong>
                                    <?= $esc($row->getEdad()) ?>
                                </p>

                                <p class="detalle">
                                    <strong>Sexo:</strong>
                                    <?= $esc($row->getSexo()) ?>
                                </p>

                                <form action="/animales/<?= (int) $row->getIdAnimal() ?>/favorito" method="POST"
                                    class="formulario-accion" onclick="event.stopPropagation()"
                                    onsubmit="return confirm('¿Quitar de favoritos?')">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit">Quitar de favoritos</button>
                                </form>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <?php
                break;

            /*
            |--------------------------------------------------------------------------
            | MENSAJES RECIBIDOS
            |--------------------------------------------------------------------------
            */

            case 'mensajes':
                ?>

                <?php if (empty($mensajes)): ?>

                    <p class="mensaje-vacio">
                        No tienes mensajes.
                    </p>

                <?php else: ?>

                    <div class="tarjetas-grid tarjetas-mensajes">

                        <?php foreach ($mensajes as $row): ?>

                            <?php
                            $usuarioRemitente = UsuarioModel::get(
                                $row->getIdUsuarioManda()
                            );

                            $nombreRemitente = $usuarioRemitente
                                ? $usuarioRemitente->getNombreUsuario()
                                : 'Usuario desconocido';
                            ?>

                            <article class="tarjeta-listado"
                                onclick="window.location.href='/mensajes/show/<?= (int) $row->getIdMensaje() ?>'">

                                <p class="detalle">
                                    <strong>De:</strong>
                                    <?= $esc($nombreRemitente) ?>
                                </p>

                                <p class="detalle">
                                    <?= nl2br($esc($row->getContenido())) ?>
                                </p>

                                <p class="detalle">
                                    <strong>Fecha:</strong>
                                    <?= $esc($row->getFechaEnvio()) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <?php
                break;

            /*
            |--------------------------------------------------------------------------
            | REFUGIOS
            |--------------------------------------------------------------------------
            */

            case 'refugios':
                ?>

                <form action="/refugios" method="GET" class="formulario-filtros">

                    <div class="campo-filtro">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="<?= $esc($_GET['nombre'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="ciudad">Ciudad</label>
                        <input type="text" id="ciudad" name="ciudad" value="<?= $esc($_GET['ciudad'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="provincia">Provincia</label>
                        <input type="text" id="provincia" name="provincia" value="<?= $esc($_GET['provincia'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="comunidad">Comunidad autónoma</label>
                        <input type="text" id="comunidad" name="comunidad" value="<?= $esc($_GET['comunidad'] ?? '') ?>">
                    </div>

                    <button type="submit">Filtrar</button>

                </form>

                <?php if (empty($refugios)): ?>

                    <p class="mensaje-vacio">
                        No hay refugios registrados.
                    </p>

                <?php else: ?>

                    <div class="tarjetas-grid">

                        <?php foreach ($refugios as $row): ?>

                            <article class="tarjeta-listado"
                                onclick="window.location.href='/refugios/<?= (int) $row->getIdRefugio() ?>'">

                                <div class="imagen-contenedor">
                                    <img src="<?= $esc($foto($row->getFotografia(), 'refugios')) ?>"
                                        alt="<?= $esc($row->getNombre()) ?>">
                                </div>

                                <h2 class="nombre">
                                    <?= $esc($row->getNombre()) ?>
                                </h2>

                                <p class="detalle">
                                    <?= $esc($row->getCiudad()) ?>
                                    <?php if ($row->getProvincia()): ?>
                                        (<?= $esc($row->getProvincia()) ?>) - <?= $esc($row->getComunidad()) ?>
                                    <?php endif; ?>
                                </p>

                                <p class="detalle">
                                    <strong>Teléfono:</strong>
                                    <?= $esc($row->getTelefono() ?: 'No disponible') ?>
                                </p>

                                <p class="detalle">
                                    <strong>Email:</strong>
                                    <?= $esc($row->getEmail()) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <?php if ($tipoUsuario === 1): ?>
                    <div class="enlaces">
                        <a href="/refugios/add">Añadir refugio</a>
                    </div>
                <?php endif; ?>

                <?php
                break;

            /*
            |--------------------------------------------------------------------------
            | USUARIOS
            |--------------------------------------------------------------------------
            */

            case 'usuarios':
                ?>

                <form action="/usuarios" method="GET" class="formulario-filtros">

                    <div class="campo-filtro">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="<?= $esc($_GET['nombre'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="apellidos">Apellidos</label>
                        <input type="text" id="apellidos" name="apellidos" value="<?= $esc($_GET['apellidos'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email" value="<?= $esc($_GET['email'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="<?= $esc($_GET['telefono'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="localidad">Localidad</label>
                        <input type="text" id="localidad" name="localidad" value="<?= $esc($_GET['localidad'] ?? '') ?>">
                    </div>

                    <div class="campo-filtro">
                        <label for="tipo">Tipo de usuario</label>
                        <select id="tipo" name="tipo">
                            <option value="">Todos</option>
                            <option value="1" <?= (string) ($_GET['tipo'] ?? '') === '1' ? 'selected' : '' ?>>
                                Administrador
                            </option>
                            <option value="2" <?= (string) ($_GET['tipo'] ?? '') === '2' ? 'selected' : '' ?>>
                                Usuario
                            </option>
                            <option value="3" <?= (string) ($_GET['tipo'] ?? '') === '3' ? 'selected' : '' ?>>
                                Refugio
                            </option>
                        </select>
                    </div>

                    <div class="campo-filtro">
                        <label for="estado">Estado</label>
                        <select id="estado" name="estado">
                            <option value="">Todos</option>
                            <option value="activo" <?= ($_GET['estado'] ?? '') === 'activo' ? 'selected' : '' ?>>
                                Activo
                            </option>
                            <option value="inactivo" <?= ($_GET['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>
                                Inactivo
                            </option>
                            <option value="bloqueado" <?= ($_GET['estado'] ?? '') === 'bloqueado' ? 'selected' : '' ?>>
                                Bloqueado
                            </option>
                        </select>
                    </div>

                    <button type="submit">Filtrar</button>

                </form>

                <?php if (empty($usuarios)): ?>

                    <p class="sin-resultados">
                        No hay usuarios.
                    </p>

                <?php else: ?>

                    <div class="tarjetas-usuarios">

                        <?php foreach ($usuarios as $row): ?>

                            <?php
                            $idUsuario = (int) $campoUsuario(
                                $row,
                                'id_usuario',
                                'getIdUsuario',
                                $campoUsuario($row, 'id', 'getId', 0)
                            );

                            $nombreUsuario = $campoUsuario(
                                $row,
                                'nombre_usuario',
                                'getNombreUsuario',
                                ''
                            );

                            $nombre = $campoUsuario($row, 'nombre', 'getNombre', '');
                            $apellidos = $campoUsuario($row, 'apellidos', 'getApellidos', '');
                            $email = $campoUsuario($row, 'email', 'getEmail', '');
                            $fotografia = $campoUsuario($row, 'fotografia', 'getFotografia', '');

                            $fotoUsuario = $fotografia
                                ? (
                                    str_starts_with((string) $fotografia, '/')
                                    ? $fotografia
                                    : '/uploads/' . ltrim((string) $fotografia, '/')
                                )
                                : '/view/img/UsuarioGenerico.png';
                            ?>

                            <article class="tarjeta-listado">

                                <div class="imagen-contenedor">
                                    <img src="<?= $esc($fotoUsuario) ?>" alt="<?= $esc($nombreUsuario) ?>">
                                </div>

                                <h2 class="nombre">
                                    <?= $esc($nombreUsuario) ?>
                                </h2>

                                <div class="usuario-info">

                                    <p>
                                        <strong>Nombre:</strong>
                                        <?= $esc($nombre) ?>
                                    </p>

                                    <p>
                                        <strong>Apellidos:</strong>
                                        <?= $esc($apellidos) ?>
                                    </p>

                                    <p>
                                        <strong>Email:</strong>
                                        <?= $esc($email) ?>
                                    </p>

                                </div>

                                <div class="acciones-usuario">

                                    <a href="/usuarios/<?= $idUsuario ?>">
                                        Ver perfil
                                    </a>

                                    <?php
                                    $idSesion = (int) ($_SESSION['usuario']['id'] ?? 0);
                                    ?>

                                    <?php if ($idSesion !== $idUsuario): ?>
                                        <a href="/usuarios/<?= $idUsuario ?>/mensajes/add">
                                            Mensaje
                                        </a>
                                    <?php endif; ?>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <?php
                break;

            default:
                ?>

                <p class="mensaje-vacio">
                    El tipo de listado solicitado no existe.
                </p>

                <?php
                break;
        }
        ?>

    </main>

    <?php include_once 'view/componentes/footer.php'; ?>

</body>

</html>