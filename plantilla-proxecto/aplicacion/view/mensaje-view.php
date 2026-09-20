<?php

$mensaje =
    $data['mensaje'] ?? [];

$usuarioManda =
    $data['usuario_manda'] ?? [];

$usuarioRecibe =
    $data['usuario_recibe'] ?? [];

if (
    $_SESSION['usuario']['id'] !== $usuarioManda->getIdUsuario() &&
    $_SESSION['usuario']['id'] !== $usuarioRecibe->getIdUsuario()
) {
    header('Location: /animales');
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Mensaje

    </title>

    <link rel="stylesheet" href="/view/css/detalle.css">

    <link rel="stylesheet" href="/view/css/layout.css">

    <link rel="stylesheet" href="/view/css/informacion.css">
    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/general.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    </body>

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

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

                    <!-- RESPONDER -->

                    <a class="boton-responder" href="/usuarios/<?= $mensaje->getIdUsuarioManda() ?>/mensajes/add">

                        Responder

                    </a>

                    <!-- ELIMINAR -->

                    <?php if ($_SESSION['usuario']['tipo'] === 1 || $_SESSION['usuario']['id'] === $mensaje->getIdUsuarioManda()): ?>

                        <form method="POST" action="/mensajes/<?= $mensaje->getIdMensaje() ?>"
                            onsubmit="return confirm('¿Eliminar mensaje?')">

                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="boton-eliminar">

                                Eliminar

                            </button>

                        </form>

                    <?php endif; ?>

                    <!-- VOLVER -->

                    <a href="/mensajes/<?= $_SESSION['usuario']['id'] ?>" class="boton-volver">

                        Volver

                    </a>

                </div>

            </div>

        <?php endif; ?>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>