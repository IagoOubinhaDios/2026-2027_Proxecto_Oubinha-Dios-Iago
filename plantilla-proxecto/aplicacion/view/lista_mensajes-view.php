<?php
use model\UsuarioModel;
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de mensajes</title>

    <link rel="stylesheet" href="/view/css/listado.css">
    <link rel="stylesheet" href="/view/css/layout.css">
    <link rel="stylesheet" href="/view/css/informacion.css">
    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/general.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap"
        rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="listado">

        <div class="cabecera-listado">

            <h1 class="titulo-pagina">

                Mensajes recibidos

            </h1>

        </div>

        <?php include "view/componentes/informacion.php"; ?>

        <?php if (empty($data['mensajes'])): ?>

            <div class="mensaje-vacio">

                No tienes mensajes

            </div>

        <?php else: ?>

            <div class="tarjetas-grid tarjetas-mensajes">

                <?php foreach ($data['mensajes'] as $row): ?>

                    <article class="tarjeta-listado"
                        onclick="window.location.href='/mensajes/show/<?= $row->getIdMensaje() ?>'">

                        <div class="detalle">

                            <?= nl2br(htmlspecialchars(
                                $row->getContenido()
                            )) ?>

                        </div>

                        <div class="detalle-secundario">

                            <strong>Fecha:</strong>

                            <?= htmlspecialchars(
                                $row->getFechaEnvio()
                            ) ?>

                        </div>

                        <div class="detalle-secundario">

                            <strong>Enviado por:</strong>

                            <?= htmlspecialchars(
                                UsuarioModel::get(
                                    $row->getIdUsuarioManda()
                                )->getNombreUsuario()
                            ) ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>