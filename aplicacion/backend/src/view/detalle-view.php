
<?php

use model\FavoritoModel;
use model\UsuarioModel;
use model\RefugioModel;

$tipo = $data['tipo'] ?? null;

$esc = static fn($valor) => htmlspecialchars(
    (string) $valor,
    ENT_QUOTES,
    'UTF-8'
);

$animal = $data['animal'] ?? null;
$refugio = $data['refugio'] ?? null;
$usuario = $data['usuario'] ?? null;
$adopcion = $data['adopcion'] ?? null;
$estado = $data['estado'] ?? null;
$comentario = $data['comentario'] ?? null;
$enfermedad = $data['enfermedad'] ?? null;
$enfermedadAnimal = $data['enfermedad_animal'] ?? null;
$mensaje = $data['mensaje'] ?? null;

$usuarioManda = $data['usuario_manda'] ?? null;
$usuarioRecibe = $data['usuario_recibe'] ?? null;

$refugios = $data['refugios'] ?? [];
$estados = $data['estados'] ?? [];
$enfermedades = $data['enfermedades'] ?? [];
$enfermedades_animal = $data['enfermedades_animal'] ?? [];
$totalAnimales = $data['total_animales'] ?? 0;

$sesionIniciada = isset($_SESSION['usuario']);
$usuarioSesion = $_SESSION['usuario'] ?? [];
$tipoSesion = $usuarioSesion['tipo'] ?? null;

$permisoModificar = false;
$usuarioLogueado = $sesionIniciada;
$esFavorito = false;

switch ($tipo) {
    case 'animal':
        if (!$animal) {
            header("Location: /animales");
            exit();
        }

        if ($usuarioLogueado) {
            $esFavorito = FavoritoModel::existe(
                (int) $usuarioSesion['id'],
                $animal->getIdAnimal()
            );
        }

        // true significa que los campos deben permanecer deshabilitados.
        $permisoModificar = !$usuarioLogueado
            || $tipoSesion == 2
            || (
                $tipoSesion == 3
                && $usuarioSesion['id_refugio'] != $animal->getIdRefugio()
            );
        break;

    case 'adopcion':
        if (
            !$sesionIniciada
            || !$adopcion
            || !$animal
            || $tipoSesion == 2
            || (
                $tipoSesion == 3
                && $usuarioSesion['id_refugio'] != $animal->getIdRefugio()
            )
        ) {
            header("Location: /animales");
            exit();
        }
        break;

    case 'comentario':
        if (!$sesionIniciada || !$comentario || !$usuario) {
            header("Location: /animales");
            exit();
        }

        $permisoModificar =
            $tipoSesion == 1
            || $usuarioSesion['id'] == $usuario->getIdUsuario();
        break;

    case 'enfermedad':
        if (!$sesionIniciada || !$enfermedad || $tipoSesion == 2) {
            header("Location: /animales");
            exit();
        }

        $permisoModificar = $tipoSesion != 2;
        break;

    case 'enfermedades_animal':

        $permisoModificar = true;
        break;

    case 'mensaje':
        if (
            !$sesionIniciada
            || !$mensaje
            || !$usuarioManda
            || !$usuarioRecibe
            || (
                $usuarioSesion['id'] != $usuarioManda->getIdUsuario()
                && $usuarioSesion['id'] != $usuarioRecibe->getIdUsuario()
            )
        ) {
            header("Location: /animales");
            exit();
        }
        break;

    case 'refugio':
        if (!$refugio) {
            header("Location: /refugios");
            exit();
        }

        $permisoModificar = !$sesionIniciada
            || !(
                $tipoSesion == 1
                || (
                    $tipoSesion == 3
                    && $usuarioSesion['id_refugio'] == $refugio->getIdRefugio()
                )
            );
        break;

    case 'usuario':
        if (
            !$usuario
            || !$sesionIniciada
            || (
                $usuarioSesion['id'] != $usuario->getIdUsuario()
                && $tipoSesion != 1
            )
        ) {
            header("Location: /animales");
            exit();
        }
        break;

    default:
        header("Location: /animales");
        exit();
}

$titulo = match ($tipo) {
    'animal' => 'Animal',
    'adopcion' => 'Adopción',
    'comentario' => 'Comentario',
    'enfermedad' => $enfermedad
        ? htmlspecialchars($enfermedad->getNombre())
        : 'Enfermedad',
    'enfermedades_animal' => 'Enfermedad del animal',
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

    <link rel="stylesheet" href="/css/fuentes.css">
    <link rel="stylesheet" href="/css/variables.css">
    <link rel="stylesheet" href="/css/general.css">
    <link rel="stylesheet" href="/css/layout.css">
    <link rel="stylesheet" href="/css/mensajes.css">
    <link rel="stylesheet" href="/css/detalle.css">

    <?php if ($tipo === 'usuario'): ?>
        <!-- Mantener temporalmente hasta migrar sus estilos a detalle.css -->
        <link rel="stylesheet" href="/css/usuario.css">
    <?php endif; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>

<body>
<?php include __DIR__ . '/componentes/header.php'; ?>

<?php switch ($tipo):
    
    case 'animal': ?>

        <main class="detalle detalle-animal">

            <img class="detalle-imagen"
                 src="<?= !empty($animal->getFotografia())
                     ? '/uploads/animales/' . htmlspecialchars($animal->getFotografia())
                     : '/assets/img/LogoPawtnersFurever2.png' ?>"
                 onerror="this.onerror=null;this.src='/assets/img/LogoPawtnersFurever2.png'"
                 alt="Fotografía del animal">

            <form class="detalle-formulario animal-card" method="POST"
                  action="/animales/<?= $animal->getIdAnimal() ?>"
                  enctype="multipart/form-data">

                <input type="hidden" name="_method" value="PUT">

                <div class="detalle-titulo">
                    <input class="detalle-nombre" type="text" name="nombre"
                           value="<?= htmlspecialchars($animal->getNombre()) ?>"
                           <?= $permisoModificar ? 'disabled' : '' ?>>
                </div>

                <div class="detalle-grupo-doble">
                    <div class="detalle-grupo">
                        <label class="detalle-label">Especie</label>
                        <input class="detalle-input" type="text" name="especie"
                               value="<?= htmlspecialchars($animal->getEspecie()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label">Raza</label>
                        <input class="detalle-input" type="text" name="raza"
                               value="<?= htmlspecialchars($animal->getRaza()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>
                </div>

                <div class="detalle-grupo-doble">
                    <div class="detalle-grupo">
                        <label class="detalle-label">Sexo</label>
                        <?php $sexo = strtolower($animal->getSexo()); ?>
                        <select class="detalle-input" name="sexo"
                                <?= $permisoModificar ? 'disabled' : '' ?>>
                            <option value="Macho" <?= $sexo === 'macho' ? 'selected' : '' ?>>Macho</option>
                            <option value="Hembra" <?= $sexo === 'hembra' ? 'selected' : '' ?>>Hembra</option>
                        </select>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label">Edad</label>
                        <input class="detalle-input" type="number" min="0" name="edad"
                               value="<?= htmlspecialchars($animal->getEdad()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>
                </div>

                <div class="detalle-grupo-doble">
                    <div class="detalle-grupo">
                        <label class="detalle-label">Peso (en kg)</label>
                        <input class="detalle-input" type="number" step="0.01" min="0"
                               name="peso" value="<?= htmlspecialchars($animal->getPeso()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label">Tamaño (en cm)</label>
                        <input class="detalle-input" type="number" step="0.01" min="0"
                               name="tamano" value="<?= htmlspecialchars($animal->getTamano()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>
                </div>

                <div class="detalle-grupo">
                    <label class="detalle-label">Estado</label>
                    <select class="detalle-input" name="id_estado"
                            <?= $permisoModificar ? 'disabled' : '' ?>>
                        <?php foreach ($estados as $estadoAnimal): ?>
                            <option value="<?= $estadoAnimal->getIdEstado() ?>"
                                <?= $estadoAnimal->getIdEstado() == $animal->getIdEstado()
                                    ? 'selected' : '' ?>>
                                <?= htmlspecialchars($estadoAnimal->getNombre()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="detalle-grupo">
                    <label class="detalle-label">Enfermedades</label>
                    <div class="detalle-lista lista-enfermedades">
                        <?php if (!empty($enfermedades_animal)): ?>
                            <?php foreach ($enfermedades_animal as $enfermedadAnimal): ?>
                                <?php foreach ($enfermedades as $enfermedadItem): ?>
                                    <?php if (
                                        $enfermedadAnimal->getIdEnfermedad()
                                        == $enfermedadItem->getIdEnfermedad()
                                    ): ?>
                                        <div class="detalle-etiqueta enfermedad-item">
                                            <?= htmlspecialchars($enfermedadItem->getNombre()) ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="detalle-vacio enfermedad-item">Sin enfermedades</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="detalle-grupo">
                    <label class="detalle-label">Fotografía</label>
                    <input class="detalle-input" type="file" name="fotografia" accept="image/*"
                           <?= $permisoModificar ? 'disabled' : '' ?>>
                </div>

                <div class="detalle-grupo">
                    <label class="detalle-label">Refugio</label>
                    <select class="detalle-input" name="id_refugio"
                            <?= $permisoModificar ? 'disabled' : '' ?>>
                        <?php foreach ($refugios as $refugioItem): ?>
                            <option value="<?= $refugioItem->getIdRefugio() ?>"
                                <?= $refugioItem->getIdRefugio() == $animal->getIdRefugio()
                                    ? 'selected' : '' ?>>
                                <?= htmlspecialchars($refugioItem->getNombre()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="detalle-grupo">
                    <label class="detalle-label">Descripción</label>
                    <textarea class="detalle-textarea" name="descripcion"
                              <?= $permisoModificar ? 'disabled' : '' ?>><?= htmlspecialchars($animal->getDescripcion()) ?></textarea>
                </div>

                <?php if (!$permisoModificar): ?>
                    <div class="detalle-acciones">
                        <button type="submit" class="detalle-boton">Modificar</button>
                    </div>
                <?php endif; ?>

            </form>

            <?php include __DIR__ . '/componentes/informacion.php'; ?>

            <div class="detalle-acciones">
                <?php if ($usuarioLogueado): ?>
                    <a class="detalle-boton detalle-boton-secundario"
                       href="/animales/<?= $animal->getIdAnimal() ?>/comentarios">Ver comentarios</a>

                    <?php if ($tipoSesion != 3 && $animal->getIdEstado() === 1): ?>
                        <a class="detalle-boton detalle-boton-secundario"
                           href="/adopciones/add/<?= $animal->getIdAnimal() ?>">Adoptar</a>
                    <?php endif; ?>

                    <?php if (
                        $tipoSesion == 1
                        || (
                            $tipoSesion == 3
                            && $usuarioSesion['id_refugio'] == $animal->getIdRefugio()
                        )
                    ): ?>
                        <a class="detalle-boton detalle-boton-secundario"
                           href="/animales/<?= $animal->getIdAnimal() ?>/adopciones">
                            Ver solicitudes de adopción
                        </a>
                        <a class="detalle-boton detalle-boton-secundario"
                           href="/animales/<?= $animal->getIdAnimal() ?>/enfermedades">
                            Ver enfermedades
                        </a>
                    <?php endif; ?>

                    <?php if ($tipoSesion != 3): ?>
                        <form method="POST" action="/animales/<?= $animal->getIdAnimal() ?>/favorito" class="formulario-favorito">
                            <?php if ($esFavorito): ?>
                                <input type="hidden" name="_method" value="DELETE">
                            <?php endif; ?>
                            <button type="submit" class="detalle-boton detalle-boton-secundario">
                                <?= $esFavorito ? 'Quitar de favoritos' : 'Añadir a favoritos' ?>
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>

                <a class="detalle-boton detalle-boton-secundario" href="/animales">Volver</a>

                <?php if ($tipoSesion == 1): ?>
                    <form
                        id="formulario-eliminar-animal"
                        method="POST"
                        action="/animales/<?= $animal->getIdAnimal() ?>"
                    >
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="detalle-boton detalle-boton-peligro">
                            Eliminar animal
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </main>

    <?php break; ?>

    <?php case 'adopcion': ?>

        <main class="detalle">
            <section class="detalle-tarjeta">
                <h1 class="detalle-titulo">Detalles de la adopción</h1>

                <div class="detalle-info">
                    <p><strong>Animal:</strong> <?= htmlspecialchars($animal->getNombre()) ?></p>
                    <p><strong>Refugio:</strong> <?= htmlspecialchars($refugio->getNombre()) ?></p>
                    <p><strong>Usuario:</strong> <?= htmlspecialchars($usuario->getNombre()) ?></p>
                    <p><strong>Estado:</strong> <?= htmlspecialchars($estado->getNombre()) ?></p>
                    <p><strong>Mensaje:</strong> <?= htmlspecialchars($adopcion->getMensaje()) ?></p>
                    <p><strong>Nombre:</strong> <?= htmlspecialchars($adopcion->getNombre()) ?></p>
                    <p><strong>Apellidos:</strong> <?= htmlspecialchars($adopcion->getApellidos()) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($adopcion->getEmail()) ?></p>
                    <p><strong>Teléfono:</strong> <?= htmlspecialchars($adopcion->getTelefono()) ?></p>
                    <p><strong>Dirección:</strong> <?= htmlspecialchars($adopcion->getDireccion()) ?></p>
                    <p><strong>Código postal:</strong> <?= htmlspecialchars($adopcion->getCodigoPostal()) ?></p>
                    <p><strong>Fecha:</strong> <?= htmlspecialchars($adopcion->getFecha()) ?></p>
                </div>

                <div class="detalle-acciones">

                    <?php include __DIR__ . '/componentes/informacion.php'; ?>
                    <?php if ($adopcion->getIdEstado() == 1): ?>
                        <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>/estado/2">
                            <input type="hidden" name="_method" value="PATCH">
                            <button class="detalle-boton" type="submit">Aceptar adopción</button>
                        </form>
                        <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>/estado/3">
                            <input type="hidden" name="_method" value="PATCH">
                            <button class="detalle-boton detalle-boton-peligro" type="submit">
                                Denegar adopción
                            </button>
                        </form>
                    <?php elseif ($adopcion->getIdEstado() == 2): ?>
                        <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>/estado/4">
                            <input type="hidden" name="_method" value="PATCH">
                            <button class="detalle-boton detalle-boton-peligro" type="submit">
                                Cancelar adopción
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if (
                        $tipoSesion == 1
                        || (
                            ($usuarioSesion['id_refugio'] ?? null) == $animal->getIdRefugio()
                            && $adopcion->getIdEstado() == 4
                        )
                    ): ?>
                        <form method="POST"
                            action="/adopciones/<?= $adopcion->getIdAdopcion() ?>"
                            class="formulario-eliminar-adopcion">

                            <input type="hidden" name="_method" value="DELETE">

                            <button class="detalle-boton detalle-boton-peligro" type="submit">
                                Eliminar adopción
                            </button>
                        </form>
                        
                    <?php endif; ?>

                    <a class="detalle-boton detalle-boton-secundario"
                       href="<?= !empty($usuarioSesion['id_refugio'])
                           ? '/refugios/' . $usuarioSesion['id_refugio'] . '/adopciones'
                           : '/adopciones' ?>">
                        Volver
                    </a>
                </div>
            </section>
        </main>

    <?php break; ?>

    <?php case 'comentario': ?>

        <main class="detalle">
            <section class="detalle-tarjeta">
                <h1 class="detalle-titulo">
                    Comentario de <?= htmlspecialchars($usuario->getNombreUsuario()) ?>
                </h1>

                <div class="detalle-tarjeta">
                    <img class="detalle-imagen"
                        src="<?= $animal->getFotografia()
                         ? '/uploads/animales/' . htmlspecialchars($animal->getFotografia())
                         : '/assets/img/LogoPawtnersFurever2.png' ?>"
                        onerror="this.onerror=null;this.src='/assets/img/LogoPawtnersFurever2.png'"
                        alt="<?= htmlspecialchars($animal->getFotografia(), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="detalle-titulo">
                        <p><?= htmlspecialchars($animal->getNombre()) ?></p>
                    </div>
                </div>

                <form class="detalle-formulario comentario-card" method="POST"
                      action="/animales/<?= $comentario->getIdAnimal() ?>/comentarios/<?= $comentario->getIdComentario() ?>">
                    <input type="hidden" name="_method" value="PUT">

                    <div class="detalle-grupo">
                        <label class="detalle-label">Comentario</label>
                        <textarea class="detalle-textarea" name="contenido"
                                  <?= !$permisoModificar ? 'disabled' : '' ?>><?= htmlspecialchars($comentario->getContenido()) ?></textarea>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label">Puntuación</label>
                        <input class="detalle-input" type="number" name="puntuacion"
                               min="0" max="5" value="<?= $comentario->getPuntuacion() ?>"
                               <?= !$permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <?php if ($permisoModificar): ?>
                        <div class="detalle-acciones">
                            <button type="submit" class="detalle-boton">Modificar</button>
                        </div>
                    <?php endif; ?>

                    <?php include __DIR__ . '/componentes/informacion.php'; ?>
                </form>

                <div class="detalle-acciones">
                    <?php if ($permisoModificar): ?>
                        <form id="formulario-eliminar-comentario"
                            method="POST"
                            action="/animales/<?= $comentario->getIdAnimal() ?>/comentarios/<?= $comentario->getIdComentario() ?>">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="detalle-boton detalle-boton-peligro">
                                Eliminar comentario
                            </button>
                        </form>
                    <?php endif; ?>

                    <a class="detalle-boton detalle-boton-secundario"
                       href="/animales/<?= $animal->getIdAnimal() ?>/comentarios">Volver</a>
                </div>
            </section>
        </main>

    <?php break; ?>

    <?php case 'enfermedad': ?>

        <main class="detalle">
            <section class="detalle-tarjeta">
                <form class="detalle-formulario enfermedad-card" method="POST"
                      action="/enfermedades/<?= $enfermedad->getIdEnfermedad() ?>">
                    <input type="hidden" name="_method" value="PATCH">
                    <input type="hidden" name="id_enfermedad"
                           value="<?= $enfermedad->getIdEnfermedad() ?>">

                    <div class="detalle-titulo">
                        <input class="detalle-nombre" type="text" name="nombre"
                               value="<?= htmlspecialchars($enfermedad->getNombre()) ?>"
                               <?= !$permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label">Descripción</label>
                        <textarea class="detalle-textarea" name="descripcion"
                                  <?= !$permisoModificar ? 'disabled' : '' ?>><?= htmlspecialchars($enfermedad->getDescripcion()) ?></textarea>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label">Tratamiento</label>
                        <textarea class="detalle-textarea" name="tratamiento"
                                  <?= !$permisoModificar ? 'disabled' : '' ?>><?= htmlspecialchars($enfermedad->getTratamiento()) ?></textarea>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label">Contagiosa</label>
                        <select class="detalle-input" name="contagiosa"
                                <?= !$permisoModificar ? 'disabled' : '' ?>>
                            <option value="1" <?= $enfermedad->isContagiosa() ? 'selected' : '' ?>>Sí</option>
                            <option value="0" <?= !$enfermedad->isContagiosa() ? 'selected' : '' ?>>No</option>
                        </select>
                    </div>

                    <?php if ($permisoModificar): ?>
                        <div class="detalle-acciones">
                            <button type="submit" class="detalle-boton">Modificar</button>
                        </div>
                    <?php endif; ?>

                </form>

                <?php include __DIR__ . '/componentes/informacion.php'; ?>

                <div class="detalle-acciones">
                    <?php if ($tipoSesion == 1): ?>
                        <form id="formulario-eliminar-enfermedad"
                            method="POST"
                            action="/enfermedades/<?= $enfermedad->getIdEnfermedad() ?>">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="detalle-boton detalle-boton-peligro">
                                Eliminar enfermedad
                            </button>
                        </form>
                    <?php endif; ?>

                    <a class="detalle-boton detalle-boton-secundario" href="/enfermedades">Volver</a>
                </div>
            </section>
        </main>

    <?php break; ?>

    <?php case 'enfermedades_animal': ?>

        <main class="detalle">
            <section class="detalle-tarjeta">

                <h1 class="detalle-titulo">
                    Enfermedad de <?= $esc($animal->getNombre()) ?>
                </h1>

                <form
                    class="detalle-formulario enfermedad-animal-card"
                    method="POST"
                    action="/animales/<?= $animal->getIdAnimal() ?>/enfermedades/<?= $enfermedadAnimal->getIdEnfermedad() ?>"
                >

                    <input type="hidden" name="_method" value="PATCH">

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="id_enfermedad">
                            Enfermedad
                        </label>

                        <select
                            class="detalle-input"
                            id="id_enfermedad"
                            name="id_enfermedad"
                            required>

                            <?php foreach ($enfermedades as $opcion): ?>

                                <option value="<?= (int) $opcion->getIdEnfermedad() ?>"
                                    <?= (int) $opcion->getIdEnfermedad() === (int) $enfermedad->getIdEnfermedad()
                                        ? 'selected'
                                        : '' ?>>

                                    <?= $esc($opcion->getNombre()) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="estado">
                            Estado
                        </label>
                        <input
                            class="detalle-input"
                            type="text"
                            id="estado"
                            name="estado"
                            value="<?= $esc($enfermedadAnimal->getEstado()) ?>"
                            required
                        >
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="observaciones">
                            Observaciones
                        </label>
                        <textarea
                            class="detalle-textarea"
                            id="observaciones"
                            name="observaciones"
                        ><?= $esc($enfermedadAnimal->getObservaciones()) ?></textarea>
                    </div>

                    <div class="detalle-acciones">
                        <button
                            type="submit"
                            class="detalle-boton"
                        >
                            Modificar
                        </button>

                        <a
                            class="detalle-boton detalle-boton-secundario"
                            href="/animales/<?= $animal->getIdAnimal() ?>/enfermedades"
                        >
                            Volver
                        </a>
                    </div>

                    <?php include __DIR__ . '/componentes/informacion.php'; ?>

                </form>

            </section>
        </main>

    <?php break; ?>

    <?php case 'mensaje': ?>

        <main class="detalle">
            <?php if (!$mensaje): ?>
                <div class="detalle-vacio">Mensaje no encontrado</div>
            <?php else: ?>
                <section class="detalle-tarjeta">
                    <h1 class="detalle-titulo">Mensaje</h1>

                    <?php include __DIR__ . '/componentes/informacion.php'; ?>

                    <div class="detalle-grupo mensaje-bloque">
                        <strong>Contenido</strong>
                        <p><?= nl2br(htmlspecialchars($mensaje->getContenido())) ?></p>
                    </div>

                    <div class="detalle-grupo mensaje-bloque">
                        <strong>Fecha de envío</strong>
                        <p><?= htmlspecialchars($mensaje->getFechaEnvio()) ?></p>
                    </div>

                    <div class="detalle-grupo mensaje-bloque">
                        <strong>Usuario que envía</strong>
                        <p><?= htmlspecialchars($usuarioManda?->getNombreUsuario() ?? 'Desconocido') ?></p>
                    </div>

                    <div class="detalle-acciones">
                        <a class="detalle-boton" href="/usuarios/<?= $mensaje->getIdUsuarioManda() ?>/mensajes/add">
                            Responder
                        </a>

                        <?php if (
                            $tipoSesion == 1
                            || $usuarioSesion['id'] == $mensaje->getIdUsuarioManda()
                        ): ?>
                            <form method="POST" action="/mensajes/<?= $mensaje->getIdMensaje() ?>"
                                  onsubmit="return confirm('¿Eliminar mensaje?')">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="detalle-boton detalle-boton-peligro">
                                    Eliminar mensaje
                                </button>
                            </form>
                        <?php endif; ?>

                        <a class="detalle-boton detalle-boton-secundario"
                           href="/mensajes/<?= $usuarioSesion['id'] ?>">Volver</a>
                    </div>
                </section>
            <?php endif; ?>
        </main>

    <?php break; ?>

    <?php case 'refugio': ?>

        <?php
        $usuarioRefugio = UsuarioModel::getByIdRefugio(
            (int) $refugio->getIdRefugio()
        );
        ?>

        <main class="detalle detalle-refugio">
            <section class="detalle-tarjeta">
                <img class="detalle-imagen"
                     src="<?= $refugio->getFotografia()
                         ? '/uploads/refugios/' . htmlspecialchars($refugio->getFotografia())
                         : '/assets/img/Refugio.png' ?>"
                     onerror="this.onerror=null;this.src='/assets/img/Refugio.png'"
                     alt="Fotografía del refugio">

                <form class="detalle-formulario refugio-card" method="POST"
                      action="/refugios/<?= $refugio->getIdRefugio() ?>"
                      enctype="multipart/form-data">
                    <input type="hidden" name="_method" value="PUT">

                    <div class="detalle-titulo">
                        <input class="detalle-nombre" type="text" name="nombre"
                               value="<?= htmlspecialchars($refugio->getNombre()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="ciudad">Ciudad</label>
                        <input class="detalle-input" id="ciudad" name="ciudad" type="text"
                               value="<?= htmlspecialchars($refugio->getCiudad()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="provincia">Provincia</label>
                        <input class="detalle-input" id="provincia" name="provincia" type="text"
                               value="<?= htmlspecialchars($refugio->getProvincia()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="direccion">Dirección</label>
                        <input class="detalle-input" id="direccion" name="direccion" type="text"
                               value="<?= htmlspecialchars($refugio->getDireccion()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="email">Correo electrónico</label>
                        <input class="detalle-input" id="email" name="email" type="email"
                               value="<?= htmlspecialchars($refugio->getEmail()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="telefono">Teléfono</label>
                        <input class="detalle-input" id="telefono" name="telefono" type="text"
                               value="<?= htmlspecialchars($refugio->getTelefono()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="comunidad">Comunidad autónoma</label>
                        <input class="detalle-input" id="comunidad" name="comunidad" type="text"
                               value="<?= htmlspecialchars($refugio->getComunidad()) ?>"
                               <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="fotografia">Fotografía</label>
                        <input class="detalle-input" id="fotografia" name="fotografia" type="file"
                               accept="image/*" <?= $permisoModificar ? 'disabled' : '' ?>>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label" for="descripcion">Descripción</label>
                        <textarea class="detalle-textarea" id="descripcion" name="descripcion"
                                  <?= $permisoModificar ? 'disabled' : '' ?>><?= htmlspecialchars($refugio->getDescripcion()) ?></textarea>
                    </div>

                    <div class="detalle-grupo">
                        <label class="detalle-label">Total de animales</label>
                        <p><?= htmlspecialchars((string) $totalAnimales) ?></p>
                    </div>

                    <?php if (!$permisoModificar): ?>
                        <div class="detalle-acciones">
                            <button class="detalle-boton" type="submit">Modificar</button>
                        </div>
                    <?php endif; ?>

                </form>

                <?php include __DIR__ . '/componentes/informacion.php'; ?>

                <div class="detalle-acciones">
                    <a class="detalle-boton detalle-boton-secundario"
                       href="/animales?id_refugio=<?= $refugio->getIdRefugio() ?>">
                        Ver animales
                    </a>
                    <a class="detalle-boton detalle-boton-secundario" href="/refugios">Volver</a>

                    <?php if ($tipoSesion == 1): ?>
                        <form
                            id="formulario-eliminar-refugio"
                            method="POST"
                            action="/refugios/<?= $refugio->getIdRefugio() ?>"
                        >
                            <button class="detalle-boton detalle-boton-peligro" type="submit">Eliminar refugio</button>
                        </form>
                    <?php endif; ?>

                    <?php if (
                        $usuarioRefugio
                        && (
                            in_array($tipoSesion, [1, 2], true)
                            || (
                                $tipoSesion == 3
                                && !empty($usuarioSesion['premium'])
                                && $refugio->getIdRefugio() != ($usuarioSesion['id_refugio'] ?? null)
                            )
                        )
                    ): ?>
                        <a class="detalle-boton detalle-boton-secundario"
                            href="/usuarios/<?= $usuarioRefugio->getIdUsuario() ?>/mensajes/add">
                        Mandar mensaje
                        </a>
                    <?php endif; ?>
                </div>
            </section>
        </main>

    <?php break; ?>

    <?php case 'usuario': ?>

        <main class="detalle detalle-usuario">
            <?php if (!$usuario): ?>
                <div class="detalle-vacio">Usuario no encontrado</div>
            <?php else: ?>

                <form class="detalle-formulario usuario-card"
                      method="POST" action="/usuarios/<?= $usuario->getIdUsuario() ?>"
                      enctype="multipart/form-data">
                    <input type="hidden" name="_method" value="PUT">

                    <div class="detalle-grupo usuario-imagen">
                        <img class="detalle-imagen"
                             src="<?= !empty($usuario->getFotografia())
                                 ? '/uploads/usuarios/' . htmlspecialchars($usuario->getFotografia())
                                 : '/assets/img/UsuarioGenerico.png' ?>"
                             onerror="this.onerror=null;this.src='/assets/img/UsuarioGenerico.png'"
                             alt="Foto de usuario">
                    </div>

                    <div class="detalle-info usuario-info">
                        <h1 class="detalle-titulo"><?= htmlspecialchars($usuario->getNombreUsuario()) ?></h1>

                        <div class="detalle-grupo">
                            <label class="detalle-label" for="nombre_usuario">Nombre de usuario</label>
                            <input class="detalle-input" type="text" id="nombre_usuario"
                                   name="nombre_usuario"
                                   value="<?= htmlspecialchars($usuario->getNombreUsuario() ?? '') ?>">
                        </div>

                        <div class="detalle-grupo">
                            <label class="detalle-label" for="nombre">Nombre</label>
                            <input class="detalle-input" type="text" id="nombre" name="nombre"
                                   value="<?= htmlspecialchars($usuario->getNombre() ?? '') ?>">
                        </div>

                        <div class="detalle-grupo">
                            <label class="detalle-label" for="apellidos">Apellidos</label>
                            <input class="detalle-input" type="text" id="apellidos" name="apellidos"
                                   value="<?= htmlspecialchars($usuario->getApellidos() ?? '') ?>">
                        </div>

                        <div class="detalle-grupo">
                            <label class="detalle-label" for="email">Email</label>
                            <input class="detalle-input" type="email" id="email" name="email"
                                   value="<?= htmlspecialchars($usuario->getEmail()) ?>" required>
                        </div>

                        <div class="detalle-grupo">
                            <label class="detalle-label" for="telefono">Teléfono</label>
                            <input class="detalle-input" type="tel" id="telefono" name="telefono"
                                   value="<?= htmlspecialchars($usuario->getTelefono() ?? '') ?>">
                        </div>

                        <div class="detalle-grupo">
                            <label class="detalle-label" for="localizacion">Localización</label>
                            <input class="detalle-input" type="text" id="localizacion" name="localizacion"
                                   value="<?= htmlspecialchars($usuario->getLocalizacion() ?? '') ?>">
                        </div>

                        <div class="detalle-grupo">
                            <label class="detalle-label" for="estado">Estado</label>
                            <?php if ($tipoSesion == 1): ?>
                                <select class="detalle-input" id="estado" name="estado">
                                    <option value="activo" <?= $usuario->getEstado() === 'activo' ? 'selected' : '' ?>>Activo</option>
                                    <option value="inactivo" <?= $usuario->getEstado() === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                                    <option value="bloqueado" <?= $usuario->getEstado() === 'bloqueado' ? 'selected' : '' ?>>Bloqueado</option>
                                </select>
                            <?php else: ?>
                                <input class="detalle-input" type="text"
                                       value="<?= htmlspecialchars($usuario->getEstado()) ?>" readonly>
                            <?php endif; ?>
                        </div>

                        <div class="detalle-grupo">
                            <label class="detalle-label" for="fecha_registro">Fecha de registro</label>
                            <input class="detalle-input" type="date" id="fecha_registro"
                                   value="<?= date('Y-m-d', strtotime($usuario->getFechaRegistro())) ?>"
                                   readonly>
                        </div>

                        <div class="detalle-grupo">
                            <label class="detalle-label" for="fotografia">Fotografía</label>
                            <input class="detalle-input" type="file" id="fotografia"
                                   name="fotografia" accept="image/*">
                        </div>

                        <?php if ($usuario->getIdTipo() == 3 && $usuario->getIdRefugio()): ?>
                            <div class="detalle-grupo">
                                <label class="detalle-label" for="premium">Premium</label>
                                <?php if ($tipoSesion == 1): ?>
                                    <select class="detalle-input" id="premium" name="premium">
                                        <option value="1" <?= $usuario->getPremium() ? 'selected' : '' ?>>Sí</option>
                                        <option value="0" <?= !$usuario->getPremium() ? 'selected' : '' ?>>No</option>
                                    </select>
                                <?php else: ?>
                                    <input class="detalle-input" type="text"
                                           value="<?= $usuario->getPremium() ? 'Sí' : 'No' ?>" readonly>
                                <?php endif; ?>
                            </div>

                            <div class="detalle-grupo">
                                <label class="detalle-label" for="refugio">Refugio asociado</label>
                                <input class="detalle-input" type="text" id="refugio"
                                       value="<?= htmlspecialchars(
                                           RefugioModel::getById($usuario->getIdRefugio())->getNombre()
                                       ) ?>" readonly>
                            </div>
                        <?php endif; ?>

                        <?php if (
                            $tipoSesion == 1
                            || $usuarioSesion['id'] == $usuario->getIdUsuario()
                        ): ?>
                            <div class="detalle-acciones">
                                <button class="detalle-boton" type="submit">Modificar</button>
                            </div>
                        <?php endif; ?>

                        <?php include __DIR__ . '/componentes/informacion.php'; ?>
                    </div>
                </form>

                <div class="detalle-acciones acciones-usuario">
                    <?php if ($usuarioSesion['id'] != $usuario->getIdUsuario()): ?>
                        <a class="detalle-boton detalle-boton-secundario"
                           href="/usuarios/<?= $usuario->getIdUsuario() ?>/mensajes/add">
                            Enviar mensaje
                        </a>
                    <?php endif; ?>

                    <?php if (
                        $usuarioSesion['id'] == $usuario->getIdUsuario()
                        || $tipoSesion == 1
                    ): ?>
                        <form
                            id="formulario-eliminar-usuario"
                            method="POST"
                            action="/usuarios/<?= $usuario->getIdUsuario() ?>"
                        >
                            <input type="hidden" name="_method" value="DELETE">

                            <button class="detalle-boton detalle-boton-peligro" type="submit">Eliminar cuenta</button>
                        </form>
                    <?php endif; ?>

                    <?php if ($tipoSesion == 1): ?>
                        <a class="detalle-boton detalle-boton-secundario" href="/usuarios">
                            Volver
                        </a>
                    <?php endif; ?>
                </div>

            <?php endif; ?>
        </main>

    <?php break; ?>

<?php endswitch; ?>

<?php include __DIR__ . '/componentes/footer.php'; ?>
</body>

<script src="/js/funciones.js"></script>

<?php if ($tipo !== 'mensaje'): ?>
    <script src="/js/<?= $esc($tipo)?>.js" ></script>
<?php endif; ?>

<?php if ($tipo === 'animal'): ?>
    <script src="/js/favorito.js"></script>
<?php endif; ?>

</html>


