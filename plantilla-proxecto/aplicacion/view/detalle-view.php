<?php

use model\FavoritoModel;
use model\UsuarioModel;
use model\RefugioModel;

$tipo = $data['tipo'] ?? null;

$animal = $data['animal'] ?? null;
$refugio = $data['refugio'] ?? null;
$usuario = $data['usuario'] ?? null;

$adopcion = $data['adopcion'] ?? null;
$estado = $data['estado'] ?? null;
$comentario = $data['comentario'] ?? null;
$enfermedad = $data['enfermedad'] ?? null;
$mensaje = $data['mensaje'] ?? null;

$usuarioManda = $data['usuario_manda'] ?? null;
$usuarioRecibe = $data['usuario_recibe'] ?? null;

$refugios = $data['refugios'] ?? [];
$estados = $data['estados'] ?? [];
$enfermedades = $data['enfermedades'] ?? [];
$enfermedades_animal = $data['enfermedades_animal'] ?? [];

$totalAnimales = $data['total_animales'] ?? 0;

switch ($tipo) {

    /*
     * --------------------------------------------------------
     * ANIMAL
     * --------------------------------------------------------
     */

    case 'animal':

        $usuarioLogueado = isset($_SESSION['usuario']);

        $id_usuario = $usuarioLogueado
            ? $_SESSION['usuario']['id']
            : null;

        $esFavorito = false;

        if ($usuarioLogueado) {

            $esFavorito = FavoritoModel::existe(
                $id_usuario,
                $animal->getIdAnimal()
            );
        }

        $permisoModificar = true;

        if ($usuarioLogueado) {

            $permisoModificar =
                $_SESSION['usuario']['tipo'] == 2 ||
                (
                    $_SESSION['usuario']['tipo'] == 3 &&
                    $_SESSION['usuario']['id_refugio'] != $animal->getIdRefugio()
                );
        }

        break;


    /*
     * --------------------------------------------------------
     * ADOPCIÓN
     * --------------------------------------------------------
     */

    case 'adopcion':

        if (
            !isset($_SESSION['usuario']) ||
            $_SESSION['usuario']['tipo'] == 2 ||
            (
                $_SESSION['usuario']['tipo'] == 3 &&
                $_SESSION['usuario']['id_refugio'] != $animal->getIdRefugio()
            )
        ) {

            header("Location: /animales");
            exit();
        }

        break;


    /*
     * --------------------------------------------------------
     * COMENTARIO
     * --------------------------------------------------------
     */

    case 'comentario':

        $permisoModificar =
            $_SESSION['usuario']['tipo'] == 1 ||
            $_SESSION['usuario']['id'] == $usuario->getIdUsuario();

        break;


    /*
     * --------------------------------------------------------
     * ENFERMEDAD
     * --------------------------------------------------------
     */

    case 'enfermedad':

        if (
            !isset($_SESSION['usuario']) ||
            $_SESSION['usuario']['tipo'] == 2
        ) {

            header("Location: /animales");
            exit();
        }

        $permisoModificar =
            $_SESSION['usuario']['tipo'] !== 2;

        break;


    /*
     * --------------------------------------------------------
     * MENSAJE
     * --------------------------------------------------------
     */

    case 'mensaje':

        if (
            $_SESSION['usuario']['id'] !== $usuarioManda->getIdUsuario() &&
            $_SESSION['usuario']['id'] !== $usuarioRecibe->getIdUsuario()
        ) {

            header("Location: /animales");
            exit();
        }

        break;


    /*
     * --------------------------------------------------------
     * REFUGIO
     * --------------------------------------------------------
     */

    case 'refugio':

        /*
         * La view original obtenía estos datos desde:
         *
         * $data[0]['refugio']
         * $data[0]['total_animales']
         *
         * En la nueva estructura se recomienda que el
         * controlador los coloque directamente en $data.
         */

        $permisoModificar =
            $_SESSION['usuario']['tipo'] == 1 ||
            $_SESSION['usuario']['id_refugio'] == $refugio->getIdRefugio();

        break;


    /*
     * --------------------------------------------------------
     * USUARIO
     * --------------------------------------------------------
     */

    case 'usuario':

        if (
            $_SESSION['usuario']['id'] !== $usuario->getIdUsuario() &&
            $_SESSION['usuario']['tipo'] !== 1
        ) {

            header("Location: /animales");
            exit();
        }

        break;


    /*
     * --------------------------------------------------------
     * TIPO DESCONOCIDO
     * --------------------------------------------------------
     */

    default:

        header("Location: /animales");
        exit();
}


/*
 * ============================================================
 * TÍTULO DE LA PÁGINA
 * ============================================================
 */

$titulo = match ($tipo) {

    'animal' => 'Animal',

    'adopcion' => 'Adopción',

    'comentario' => 'Comentario',

    'enfermedad' => $enfermedad
        ? htmlspecialchars($enfermedad->getNombre())
        : 'Enfermedad',

    'mensaje' => 'Mensaje',

    'refugio' => 'Refugio',

    'usuario' => 'Perfil de usuario',

    default => 'Detalle'
};

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $titulo ?></title>

    <link rel="stylesheet" href="/view/css/detalle.css">
    <link rel="stylesheet" href="/view/css/layout.css">
    <link rel="stylesheet" href="/view/css/informacion.css">
    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/general.css">

    <?php if ($tipo === 'usuario'): ?>
        <link rel="stylesheet" href="/view/css/usuario.css">
    <?php endif; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>


    <?php

    /*
     * ============================================================
     * CONTENIDO SEGÚN EL TIPO
     * ============================================================
     */

    switch ($tipo):


        /*
         * ============================================================
         * ANIMAL
         * ============================================================
         */

        case 'animal':
            ?>

            <main class="animal">

                <img class="imagen-animal" src="<?= !empty($animal->getFotografia())
                    ? '/uploads/' . htmlspecialchars($animal->getFotografia())
                    : '/view/img/LogoPawtnersFurever2.png'
                    ?>" onerror="this.onerror=null;this.src='/view/img/LogoPawtnersFurever2.png'"
                    alt="Fotografía del animal">

                <form class="formulario" method="POST" action="/animales/<?= $animal->getIdAnimal() ?>"
                    enctype="multipart/form-data">

                    <input type="hidden" name="_method" value="PUT">


                    <!-- NOMBRE -->

                    <div class="titulo">

                        <input type="text" name="nombre" value="<?= htmlspecialchars($animal->getNombre()) ?>"
                            class="input-titulo" <?= $permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <?php include "view/componentes/informacion.php"; ?>


                    <!-- ESPECIE Y RAZA -->

                    <div class="grupo-doble">

                        <div class="campo-animal">

                            <label class="label-animal">
                                Especie
                            </label>

                            <input type="text" name="especie" value="<?= htmlspecialchars($animal->getEspecie()) ?>"
                                class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                        </div>


                        <div class="campo-animal">

                            <label class="label-animal">
                                Raza
                            </label>

                            <input type="text" name="raza" value="<?= htmlspecialchars($animal->getRaza()) ?>"
                                class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                        </div>

                    </div>


                    <!-- SEXO Y EDAD -->

                    <div class="grupo-doble">

                        <div class="campo-animal">

                            <label class="label-animal">
                                Sexo
                            </label>

                            <?php $sexo = strtolower($animal->getSexo()); ?>

                            <select name="sexo" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                                <option value="Macho" <?= $sexo === 'macho' ? 'selected' : '' ?>>
                                    Macho
                                </option>

                                <option value="Hembra" <?= $sexo === 'hembra' ? 'selected' : '' ?>>
                                    Hembra
                                </option>

                            </select>

                        </div>


                        <div class="campo-animal">

                            <label class="label-animal">
                                Edad
                            </label>

                            <input type="number" min="0" name="edad" value="<?= htmlspecialchars($animal->getEdad()) ?>"
                                class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                        </div>

                    </div>


                    <!-- PESO Y TAMAÑO -->

                    <div class="grupo-doble">

                        <div class="campo-animal">

                            <label class="label-animal">
                                Peso (en kg)
                            </label>

                            <input type="number" step="0.01" min="0" name="peso"
                                value="<?= htmlspecialchars($animal->getPeso()) ?>" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                        </div>


                        <div class="campo-animal">

                            <label class="label-animal">
                                Tamaño (en cm)
                            </label>

                            <input type="number" step="0.01" min="0" name="tamano"
                                value="<?= htmlspecialchars($animal->getTamano()) ?>" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                        </div>

                    </div>


                    <!-- ESTADO -->

                    <div class="grupo-animal">

                        <label class="label-animal">
                            Estado
                        </label>

                        <select name="id_estado" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                            <?php foreach ($estados as $estadoAnimal): ?>

                                <option value="<?= $estadoAnimal->getIdEstado() ?>"
                                    <?= $estadoAnimal->getIdEstado() == $animal->getIdEstado()
                                        ? 'selected'
                                        : ''
                                        ?>>
                                    <?= htmlspecialchars($estadoAnimal->getNombre()) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- ENFERMEDADES -->

                    <div class="grupo-animal">

                        <label class="label-animal">
                            Enfermedades
                        </label>

                        <div class="lista-enfermedades">

                            <?php if (!empty($enfermedades_animal)): ?>

                                <?php foreach ($enfermedades_animal as $enfermedadAnimal): ?>

                                    <?php foreach ($enfermedades as $enfermedadItem): ?>

                                        <?php if (
                                            $enfermedadAnimal->getIdEnfermedad()
                                            == $enfermedadItem->getIdEnfermedad()
                                        ): ?>

                                            <div class="enfermedad-item">

                                                <?= htmlspecialchars(
                                                    $enfermedadItem->getNombre()
                                                ) ?>

                                            </div>

                                        <?php endif; ?>

                                    <?php endforeach; ?>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <div class="enfermedad-item">
                                    Sin enfermedades
                                </div>

                            <?php endif; ?>

                        </div>

                    </div>


                    <!-- FOTOGRAFÍA -->

                    <div class="grupo-animal">

                        <label class="label-animal">
                            Fotografía
                        </label>

                        <input type="file" name="fotografia" accept="image/*" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <!-- REFUGIO -->

                    <div class="grupo-animal">

                        <label class="label-animal">
                            Refugio
                        </label>

                        <select name="id_refugio" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                            <?php foreach ($refugios as $refugioItem): ?>

                                <option value="<?= $refugioItem->getIdRefugio() ?>"
                                    <?= $refugioItem->getIdRefugio() == $animal->getIdRefugio()
                                        ? 'selected'
                                        : ''
                                        ?>>
                                    <?= htmlspecialchars($refugioItem->getNombre()) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- DESCRIPCIÓN -->

                    <div class="titulo-descripcion">
                        Descripción
                    </div>

                    <div class="grupo-descripcion">

                        <textarea name="descripcion" class="textarea-animal" <?= $permisoModificar ? 'disabled' : '' ?>><?= htmlspecialchars($animal->getDescripcion()) ?></textarea>

                    </div>


                    <?php if (!$permisoModificar): ?>

                        <div class="contenedor-boton">

                            <button type="submit" class="boton-animal">
                                Modificar
                            </button>

                        </div>

                    <?php endif; ?>

                </form>


                <!-- ACCIONES -->

                <?php if ($usuarioLogueado): ?>

                    <a class="boton-secundario" href="/animales/<?= $animal->getIdAnimal() ?>/comentarios">
                        Ver comentarios
                    </a>


                    <?php if (
                        $_SESSION['usuario']['tipo'] !== 3 &&
                        $animal->getIdEstado() === 1
                    ): ?>

                        <a class="boton-secundario" href="/adopciones/create/<?= $animal->getIdAnimal() ?>">
                            Adoptar
                        </a>

                    <?php endif; ?>


                    <?php if (
                        $_SESSION['usuario']['tipo'] == 1 ||
                        (
                            $_SESSION['usuario']['tipo'] == 3 &&
                            $_SESSION['usuario']['id_refugio'] == $animal->getIdRefugio()
                        )
                    ): ?>

                        <a class="boton-secundario" href="/animales/<?= $animal->getIdAnimal() ?>/adopciones">
                            Ver solicitudes de adopción
                        </a>

                        <a class="boton-secundario" href="/animales/<?= $animal->getIdAnimal() ?>/enfermedades">
                            Ver enfermedades
                        </a>

                    <?php endif; ?>


                    <?php if ($_SESSION['usuario']['tipo'] !== 3): ?>

                        <?php if (!$esFavorito): ?>

                            <form method="POST" action="/animales/<?= $animal->getIdAnimal() ?>/favorito">

                                <button type="submit" class="boton-secundario">
                                    Añadir a favoritos
                                </button>

                            </form>

                        <?php else: ?>

                            <form method="POST" action="/animales/<?= $animal->getIdAnimal() ?>/favorito">

                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit" class="boton-secundario">
                                    Quitar de favoritos
                                </button>

                            </form>

                        <?php endif; ?>

                    <?php endif; ?>

                <?php endif; ?>


                <a class="boton-secundario" href="/animales">
                    Volver
                </a>


                <?php if ($_SESSION['usuario']['tipo'] == 1): ?>

                    <form method="POST" action="/animales/<?= $animal->getIdAnimal() ?>">

                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit" class="boton-secundario">
                            Borrar animal
                        </button>

                    </form>

                <?php endif; ?>

            </main>

            <?php
            break;


        /*
         * ============================================================
         * ADOPCIÓN
         * ============================================================
         */

        case 'adopcion':
            ?>

            <main class="detalle-adopcion">

                <h1>Detalles de la Adopción</h1>

                <?php include "view/componentes/informacion.php"; ?>

                <p>
                    <strong>Animal:</strong>
                    <?= htmlspecialchars($animal->getNombre()) ?>
                </p>

                <p>
                    <strong>Refugio:</strong>
                    <?= htmlspecialchars($refugio->getNombre()) ?>
                </p>

                <p>
                    <strong>Usuario:</strong>
                    <?= htmlspecialchars($usuario->getNombre()) ?>
                </p>

                <p>
                    <strong>Estado:</strong>
                    <?= htmlspecialchars($estado->getNombre()) ?>
                </p>

                <p>
                    <strong>Mensaje:</strong>
                    <?= htmlspecialchars($adopcion->getMensaje()) ?>
                </p>

                <p>
                    <strong>Nombre:</strong>
                    <?= htmlspecialchars($adopcion->getNombre()) ?>
                </p>

                <p>
                    <strong>Apellidos:</strong>
                    <?= htmlspecialchars($adopcion->getApellidos()) ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars($adopcion->getEmail()) ?>
                </p>

                <p>
                    <strong>Teléfono:</strong>
                    <?= htmlspecialchars($adopcion->getTelefono()) ?>
                </p>

                <p>
                    <strong>Dirección:</strong>
                    <?= htmlspecialchars($adopcion->getDireccion()) ?>
                </p>

                <p>
                    <strong>Código Postal:</strong>
                    <?= htmlspecialchars($adopcion->getCodigoPostal()) ?>
                </p>

                <p>
                    <strong>Fecha:</strong>
                    <?= htmlspecialchars($adopcion->getFecha()) ?>
                </p>


                <?php if ($adopcion->getIdEstado() == 1): ?>

                    <div class="acciones-adopcion">

                        <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>/estado/2">

                            <input type="hidden" name="_method" value="PATCH">

                            <button type="submit" class="boton-secundario">
                                Aceptar adopción
                            </button>

                        </form>


                        <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>/estado/3">

                            <input type="hidden" name="_method" value="PATCH">

                            <button type="submit" class="boton-secundario boton-denegar">
                                Denegar adopción
                            </button>

                        </form>

                    </div>

                <?php endif; ?>


                <?php if ($adopcion->getIdEstado() == 2): ?>

                    <div class="acciones-adopcion">

                        <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>/estado/4">

                            <input type="hidden" name="_method" value="PATCH">

                            <button type="submit" class="boton-secundario boton-cancelar">
                                Cancelar adopción
                            </button>

                        </form>

                    </div>

                <?php endif; ?>


                <?php if (
                    $_SESSION['usuario']['tipo'] == 1 ||
                    (
                        $_SESSION['usuario']['id_refugio'] ==
                        $animal->getIdRefugio() &&
                        $adopcion->getIdEstado() == 4
                    )
                ): ?>

                    <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>"
                        onsubmit="return confirm('¿Eliminar adopción?')">

                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit" class="boton-secundario boton-denegar">
                            Eliminar adopción
                        </button>

                    </form>

                <?php endif; ?>


                <a class="boton-secundario" href="<?= $_SESSION['usuario']['id_refugio']
                    ? '/refugios/' . $_SESSION['usuario']['id_refugio'] . '/adopciones'
                    : '/animales'
                    ?>">
                    Volver
                </a>

            </main>

            <?php
            break;


        /*
         * ============================================================
         * COMENTARIO
         * ============================================================
         */

        case 'comentario':
            ?>

            <main class="contenedor-comentario">

                <h1 class="titulo-comentario">

                    Comentario de
                    <?= htmlspecialchars($usuario->getNombreUsuario()) ?>

                </h1>

                <?php include "view/componentes/informacion.php"; ?>


                <div class="tarjeta-animal-comentario">

                    <div class="imagen-animal-comentario-contenedor">

                        <img class="imagen-animal-comentario" src="<?= !empty($animal->getFotografia())
                            ? '/uploads/' . htmlspecialchars($animal->getFotografia())
                            : '/view/img/LogoPawtnersFurever2.png'
                            ?>" onerror="this.onerror=null;this.src='/view/img/LogoPawtnersFurever2.png'"
                            alt="Fotografía del animal">

                    </div>

                    <div class="nombre-animal-comentario">

                        <?= htmlspecialchars($animal->getNombre()) ?>

                    </div>

                </div>


                <form class="formulario-comentario" method="POST"
                    action="/animales/<?= $comentario->getIdAnimal() ?>/comentarios/<?= $comentario->getIdComentario() ?>">

                    <input type="hidden" name="_method" value="PUT">


                    <div class="grupo-formulario-comentario">

                        <label class="label-comentario">
                            Comentario
                        </label>

                        <textarea name="contenido" class="textarea-comentario" <?= !$permisoModificar ? 'disabled' : '' ?>><?= htmlspecialchars($comentario->getContenido()) ?></textarea>

                    </div>


                    <div class="grupo-formulario-comentario">

                        <label class="label-comentario">
                            Puntuación
                        </label>

                        <input type="number" name="puntuacion" min="0" max="5" class="input-comentario"
                            value="<?= $comentario->getPuntuacion() ?>" <?= !$permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <?php if ($permisoModificar): ?>

                        <div class="contenedor-boton-comentario">

                            <button type="submit" class="boton-comentario">
                                Modificar
                            </button>

                        </div>

                    <?php endif; ?>

                </form>


                <?php if ($permisoModificar): ?>

                    <form method="POST"
                        action="/animales/<?= $comentario->getIdAnimal() ?>/comentarios/<?= $comentario->getIdComentario() ?>">

                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit" class="boton-comentario">
                            Eliminar comentario
                        </button>

                    </form>

                <?php endif; ?>


                <div class="contenedor-volver">

                    <a class="boton-volver" href="/animales/<?= $animal->getIdAnimal() ?>/comentarios">
                        Volver
                    </a>

                </div>

            </main>

            <?php
            break;


        /*
         * ============================================================
         * ENFERMEDAD
         * ============================================================
         */

        case 'enfermedad':
            ?>

            <main class="detalle-enfermedad">

                <form class="formulario-enfermedad" method="POST" action="/enfermedades/<?= $enfermedad->getIdEnfermedad() ?>">

                    <input type="hidden" name="_method" value="PATCH">

                    <input type="hidden" name="id_enfermedad" value="<?= $enfermedad->getIdEnfermedad() ?>">


                    <div class="titulo">

                        <input type="text" name="nombre" value="<?= htmlspecialchars($enfermedad->getNombre()) ?>"
                            class="input-titulo" <?= !$permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <?php include "view/componentes/informacion.php"; ?>


                    <div class="grupo-enfermedad">

                        <label class="label-enfermedad">
                            Descripción
                        </label>

                        <textarea name="descripcion" class="textarea-enfermedad" <?= !$permisoModificar ? 'disabled' : '' ?>><?= htmlspecialchars($enfermedad->getDescripcion()) ?></textarea>

                    </div>


                    <div class="grupo-enfermedad">

                        <label class="label-enfermedad">
                            Tratamiento
                        </label>

                        <textarea name="tratamiento" class="textarea-enfermedad" <?= !$permisoModificar ? 'disabled' : '' ?>><?= htmlspecialchars($enfermedad->getTratamiento()) ?></textarea>

                    </div>


                    <div class="grupo-enfermedad">

                        <label class="label-enfermedad">
                            Contagiosa
                        </label>

                        <select name="contagiosa" class="input-enfermedad" <?= !$permisoModificar ? 'disabled' : '' ?>>

                            <option value="1" <?= $enfermedad->isContagiosa()
                                ? 'selected'
                                : ''
                                ?>>
                                Sí
                            </option>

                            <option value="0" <?= !$enfermedad->isContagiosa()
                                ? 'selected'
                                : ''
                                ?>>
                                No
                            </option>

                        </select>

                    </div>


                    <?php if ($permisoModificar): ?>

                        <div class="contenedor-boton">

                            <button type="submit" class="boton-enfermedad">
                                Modificar
                            </button>

                        </div>

                    <?php endif; ?>

                </form>


                <?php if ($_SESSION['usuario']['tipo'] === 1): ?>

                    <form method="POST" action="/enfermedades/<?= $enfermedad->getIdEnfermedad() ?>"
                        onsubmit="return confirm('¿Eliminar enfermedad?')">

                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit" class="boton-secundario boton-denegar">
                            Eliminar
                        </button>

                    </form>

                <?php endif; ?>


                <a class="boton-secundario" href="/enfermedades">
                    Volver
                </a>

            </main>

            <?php
            break;


        /*
         * ============================================================
         * MENSAJE
         * ============================================================
         */

        case 'mensaje':
            ?>

            <main class="contenedor-mensaje-view">

                <?php if (!$mensaje): ?>

                    <div class="sin-resultados">
                        Mensaje no encontrado
                    </div>

                <?php else: ?>

                    <div class="mensaje-detalle-card">

                        <h1>
                            Mensaje
                        </h1>

                        <?php include "view/componentes/informacion.php"; ?>


                        <div class="mensaje-bloque">

                            <strong>
                                Contenido
                            </strong>

                            <p>
                                <?= nl2br(htmlspecialchars(
                                    $mensaje->getContenido()
                                )) ?>
                            </p>

                        </div>


                        <div class="mensaje-bloque">

                            <strong>
                                Fecha de envío
                            </strong>

                            <p>
                                <?= htmlspecialchars(
                                    $mensaje->getFechaEnvio()
                                ) ?>
                            </p>

                        </div>


                        <div class="mensaje-bloque">

                            <strong>
                                Usuario que envía
                            </strong>

                            <p>
                                <?= htmlspecialchars(
                                    $usuarioManda?->getNombreUsuario()
                                    ?? 'Desconocido'
                                ) ?>
                            </p>

                        </div>


                        <div class="acciones-mensaje-view">


                            <a class="boton-responder" href="/usuarios/<?= $mensaje->getIdUsuarioManda() ?>/mensajes/add">
                                Responder
                            </a>


                            <?php if (
                                $_SESSION['usuario']['tipo'] === 1 ||
                                $_SESSION['usuario']['id'] ===
                                $mensaje->getIdUsuarioManda()
                            ): ?>

                                <form method="POST" action="/mensajes/<?= $mensaje->getIdMensaje() ?>"
                                    onsubmit="return confirm('¿Eliminar mensaje?')">

                                    <input type="hidden" name="_method" value="DELETE">

                                    <button type="submit" class="boton-eliminar">
                                        Eliminar
                                    </button>

                                </form>

                            <?php endif; ?>


                            <a href="/mensajes/<?= $_SESSION['usuario']['id'] ?>" class="boton-volver">
                                Volver
                            </a>

                        </div>

                    </div>

                <?php endif; ?>

            </main>

            <?php
            break;


        /*
         * ============================================================
         * REFUGIO
         * ============================================================
         */

        case 'refugio':

            $usuarioRefugio = UsuarioModel::getByIdRefugio(
                (int) $refugio->getIdRefugio()
            );

            ?>

            <main class="refugio">


                <img class="imagen-refugio" src="<?= $refugio->getFotografia()
                    ? '/uploads/' . htmlspecialchars($refugio->getFotografia())
                    : '/view/img/Refugio.png'
                    ?>" onerror="this.onerror=null;this.src='/view/img/Refugio.png'" alt="Fotografía del refugio">


                <form class="formulario-refugio" method="POST" action="/refugios/<?= $refugio->getIdRefugio() ?>"
                    enctype="multipart/form-data">

                    <input type="hidden" name="_method" value="PUT">


                    <div class="titulo">

                        <input type="text" name="nombre" value="<?= htmlspecialchars($refugio->getNombre()) ?>"
                            class="input-titulo" <?= $permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <div class="grupo-refugio">

                        <label for="ciudad">
                            Ciudad:
                        </label>

                        <input id="ciudad" type="text" name="ciudad" value="<?= htmlspecialchars($refugio->getCiudad()) ?>"
                            <?= $permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <div class="grupo-refugio">

                        <label for="provincia">
                            Provincia:
                        </label>

                        <input id="provincia" type="text" name="provincia"
                            value="<?= htmlspecialchars($refugio->getProvincia()) ?>" <?= $permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <div class="grupo-refugio">

                        <label for="direccion">
                            Dirección:
                        </label>

                        <input id="direccion" type="text" name="direccion"
                            value="<?= htmlspecialchars($refugio->getDireccion()) ?>" <?= $permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <div class="grupo-refugio">

                        <label for="email">
                            Correo electrónico:
                        </label>

                        <input id="email" type="email" name="email" value="<?= htmlspecialchars($refugio->getEmail()) ?>"
                            <?= $permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <div class="grupo-refugio">

                        <label for="telefono">
                            Teléfono:
                        </label>

                        <input id="telefono" type="text" name="telefono"
                            value="<?= htmlspecialchars($refugio->getTelefono()) ?>" <?= $permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <div class="grupo-refugio">

                        <label for="comunidad">
                            Comunidad autónoma:
                        </label>

                        <input id="comunidad" type="text" name="comunidad"
                            value="<?= htmlspecialchars($refugio->getComunidad()) ?>" <?= $permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <div class="grupo-refugio">

                        <label for="fotografia">
                            Fotografía:
                        </label>

                        <input id="fotografia" type="file" name="fotografia" accept="image/*" <?= $permisoModificar ? 'disabled' : '' ?>>

                    </div>


                    <div class="grupo-refugio">

                        <label for="descripcion">
                            Descripción:
                        </label>

                        <textarea id="descripcion" name="descripcion" <?= $permisoModificar ? 'disabled' : '' ?>><?= htmlspecialchars($refugio->getDescripcion()) ?></textarea>

                    </div>


                    <div class="grupo-refugio">

                        <label>
                            Total de animales:
                        </label>

                        <p>
                            <?= htmlspecialchars($totalAnimales) ?>
                        </p>

                    </div>


                    <?php if (
                        $_SESSION['usuario']['tipo'] == 1 ||
                        $_SESSION['usuario']['id_refugio'] ==
                        $refugio->getIdRefugio()
                    ): ?>

                        <button type="submit">
                            Modificar
                        </button>

                    <?php endif; ?>

                </form>


                <div>


                    <a href="/animales?id_refugio=<?= $refugio->getIdRefugio() ?>">
                        Ver animales
                    </a>


                    <a href="/refugios">
                        Volver
                    </a>


                    <?php if ($_SESSION['usuario']['tipo'] == 1): ?>

                        <form method="POST" action="/refugios/<?= $refugio->getIdRefugio() ?>">

                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit">
                                Borrar refugio
                            </button>

                        </form>

                    <?php endif; ?>


                    <?php if (
                        $usuarioRefugio &&
                        (
                            $_SESSION['usuario']['tipo'] === 1 ||
                            $_SESSION['usuario']['tipo'] === 2 ||
                            (
                                $_SESSION['usuario']['tipo'] === 3 &&
                                $_SESSION['usuario']['premium'] === true &&
                                $refugio->getIdRefugio() !==
                                $_SESSION['usuario']['id_refugio']
                            )
                        )
                    ): ?>

                        <a class="boton-secundario-refugio" href="/usuarios/<?= $usuarioRefugio->getIdUsuario() ?>/mensajes/add">
                            Mandar mensaje
                        </a>

                    <?php endif; ?>

                </div>

            </main>

            <?php
            break;


            /*
             * ============================================================
             * USUARIO
             * ============================================================
             */

        case 'usuario':
            ?>

            <main class="contenedor-usuario">

                <?php if (!$usuario): ?>

                    <div class="sin-resultados">
                        Usuario no encontrado
                    </div>

                <?php else: ?>

                    <form class="usuario-card" method="POST" action="/usuarios/<?= $usuario->getIdUsuario() ?>"
                        enctype="multipart/form-data">

                        <input type="hidden" name="_method" value="PUT">


                        <!-- FOTO -->

                        <div class="usuario-imagen">

                            <img src="<?= !empty($usuario->getFotografia())
                                ? '/uploads/' .
                                htmlspecialchars($usuario->getFotografia())
                                : '/view/img/UsuarioGenerico.png'
                                ?>" alt="Foto usuario">

                        </div>


                        <?php include "view/componentes/informacion.php"; ?>


                        <div class="usuario-info">

                            <h1>

                                <?= htmlspecialchars(
                                    $usuario->getNombreUsuario()
                                ) ?>

                            </h1>


                            <div class="usuario-datos">


                                <div class="dato">

                                    <label for="nombre_usuario">
                                        Nombre de usuario
                                    </label>

                                    <input type="text" id="nombre_usuario" name="nombre_usuario" value="<?= htmlspecialchars(
                                        $usuario->getNombreUsuario() ?? ''
                                    ) ?>">

                                </div>


                                <div class="dato">

                                    <label for="nombre">
                                        Nombre
                                    </label>

                                    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars(
                                        $usuario->getNombre() ?? ''
                                    ) ?>">

                                </div>


                                <div class="dato">

                                    <label for="apellidos">
                                        Apellidos
                                    </label>

                                    <input type="text" id="apellidos" name="apellidos" value="<?= htmlspecialchars(
                                        $usuario->getApellidos() ?? ''
                                    ) ?>">

                                </div>


                                <div class="dato">

                                    <label for="email">
                                        Email
                                    </label>

                                    <input type="email" id="email" name="email" value="<?= htmlspecialchars(
                                        $usuario->getEmail()
                                    ) ?>" required>

                                </div>


                                <div class="dato">

                                    <label for="telefono">
                                        Teléfono
                                    </label>

                                    <input type="tel" id="telefono" name="telefono" value="<?= htmlspecialchars(
                                        $usuario->getTelefono() ?? ''
                                    ) ?>">

                                </div>


                                <div class="dato">

                                    <label for="localizacion">
                                        Localización
                                    </label>

                                    <input type="text" id="localizacion" name="localizacion" value="<?= htmlspecialchars(
                                        $usuario->getLocalizacion() ?? ''
                                    ) ?>">

                                </div>


                                <div class="dato">

                                    <label for="estado">
                                        Estado
                                    </label>


                                    <?php if ($_SESSION['usuario']['tipo'] == 1): ?>

                                        <select id="estado" name="estado">

                                            <option value="activo" <?= $usuario->getEstado() === 'activo'
                                                ? 'selected'
                                                : ''
                                                ?>>
                                                Activo
                                            </option>

                                            <option value="inactivo" <?= $usuario->getEstado() === 'inactivo'
                                                ? 'selected'
                                                : ''
                                                ?>>
                                                Inactivo
                                            </option>

                                            <option value="bloqueado" <?= $usuario->getEstado() === 'bloqueado'
                                                ? 'selected'
                                                : ''
                                                ?>>
                                                Bloqueado
                                            </option>

                                        </select>

                                    <?php else: ?>

                                        <input type="text" value="<?= htmlspecialchars(
                                            $usuario->getEstado()
                                        ) ?>" readonly>

                                    <?php endif; ?>

                                </div>


                                <div class="dato">

                                    <label for="fecha_registro">
                                        Fecha de registro
                                    </label>

                                    <input type="date" id="fecha_registro" value="<?= date(
                                        'Y-m-d',
                                        strtotime(
                                            $usuario->getFechaRegistro()
                                        )
                                    ) ?>" readonly>

                                </div>


                                <div class="usuario-imagen">

                                    <label for="fotografia">
                                        Fotografía:
                                    </label>

                                    <input type="file" id="fotografia" name="fotografia" accept="image/*">

                                </div>


                                <?php if (
                                    $usuario->getIdTipo() == 3 &&
                                    $usuario->getIdRefugio()
                                ): ?>

                                    <div class="dato">

                                        <label for="premium">
                                            Premium
                                        </label>


                                        <?php if (
                                            $_SESSION['usuario']['tipo'] == 1
                                        ): ?>

                                            <select id="premium" name="premium">

                                                <option value="1" <?= $usuario->getPremium()
                                                    ? 'selected'
                                                    : ''
                                                    ?>>
                                                    Sí
                                                </option>

                                                <option value="0" <?= !$usuario->getPremium()
                                                    ? 'selected'
                                                    : ''
                                                    ?>>
                                                    No
                                                </option>

                                            </select>

                                        <?php else: ?>

                                            <input type="text" value="<?= $usuario->getPremium()
                                                ? 'Sí'
                                                : 'No'
                                                ?>" readonly>

                                        <?php endif; ?>

                                    </div>


                                    <div class="dato">

                                        <label for="refugio">
                                            Refugio asociado
                                        </label>

                                        <input type="text" id="refugio" value="<?= htmlspecialchars(
                                            RefugioModel::getById(
                                                $usuario->getIdRefugio()
                                            )->getNombre()
                                        ) ?>" readonly>

                                    </div>

                                <?php endif; ?>

                            </div>


                            <?php if (
                                isset($_SESSION['usuario']) &&
                                (
                                    $_SESSION['usuario']['tipo'] == 1 ||
                                    $_SESSION['usuario']['id'] ==
                                    $usuario->getIdUsuario()
                                )
                            ): ?>

                                <button type="submit" class="boton-editar">
                                    Modificar
                                </button>

                            <?php endif; ?>

                        </div>

                    </form>


                    <!-- BOTONES -->

                    <div class="acciones-usuario">


                        <?php if (
                            isset($_SESSION['usuario']) &&
                            $_SESSION['usuario']['id'] !=
                            $usuario->getIdUsuario()
                        ): ?>

                            <a href="/usuarios/<?= $usuario->getIdUsuario() ?>/mensajes/add" class="boton-mensaje">
                                Enviar mensaje
                            </a>

                        <?php endif; ?>


                        <?php if (
                            isset($_SESSION['usuario']) &&
                            (
                                $_SESSION['usuario']['id'] ==
                                $usuario->getIdUsuario() ||
                                $_SESSION['usuario']['tipo'] == 1
                            )
                        ): ?>

                            <form method="POST" action="/usuarios/<?= $usuario->getIdUsuario() ?>"
                                onsubmit="return confirm('¿Eliminar usuario?')">

                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit" class="boton-eliminar">
                                    Eliminar cuenta
                                </button>

                            </form>

                        <?php endif; ?>


                        <a href="/usuarios" class="boton-volver">
                            Volver
                        </a>

                    </div>

                <?php endif; ?>

            </main>

            <?php
            break;

    endswitch;

    ?>


    <?php include "view/componentes/footer.php"; ?>

</body>

</html>