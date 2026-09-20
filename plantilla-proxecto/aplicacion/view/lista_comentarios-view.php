<?php
use model\UsuarioModel;

$comentarios = $data['comentarios'] ?? [];
$animal = $data['animal'] ?? [];

$id_usuario = $_SESSION['usuario']['id'] ?? null;
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de comentarios</title>

    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/listado.css">
    <link rel="stylesheet" href="/view/css/layout.css">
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

                Comentarios de <?= htmlspecialchars($animal->getNombre()) ?>

            </h1>

        </div>

        <?php include "view/componentes/informacion.php"; ?>

        <div class="imagen-contenedor"
            style="max-width:260px; margin:0 auto var(--espaciado-lg); border-radius:var(--radio-mediano);">

            <img
                src="<?= !empty($animal->getFotografia())
                    ? '/uploads/' . htmlspecialchars($animal->getFotografia())
                    : '/view/img/LogoPawtnersFurever2.png' ?>"
                alt="<?= htmlspecialchars($animal->getNombre()) ?>"
                onerror="this.onerror=null;this.src='/view/img/LogoPawtnersFurever2.png';">

        </div>

        <?php if (empty($comentarios)): ?>

            <div class="mensaje-vacio">

                No hay comentarios registrados

            </div>

        <?php else: ?>

            <div class="tarjetas-grid tarjetas-mensajes">

                <?php foreach ($comentarios as $row): ?>

                    <article
                        class="tarjeta-listado"
                        onclick="window.location.href='/animales/<?= $row->getIdAnimal() ?>/comentarios/<?= $row->getIdComentario() ?>'">

                        <div class="detalle-secundario">

                            <strong>Puntuación:</strong>

                            <?= $row->getPuntuacion() !== null
                                ? htmlspecialchars($row->getPuntuacion())
                                : 'Sin puntuación' ?>

                        </div>

                        <div class="detalle">

                            <strong>Usuario:</strong>

                            <?php
                            $usuario = UsuarioModel::getById(
                                (int) $row->getIdUsuario()
                            );

                            echo htmlspecialchars(
                                $usuario->getNombreUsuario()
                            );
                            ?>

                        </div>

                        <div class="detalle">

                            <?= nl2br(
                                htmlspecialchars(
                                    $row->getContenido()
                                )
                            ) ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <div class="enlaces">

            <?php if ($_SESSION['usuario']['tipo'] !== 3): ?>

                <a href="/animales/<?= $animal->getIdAnimal() ?>/comentarios/add">

                    Añadir comentario

                </a>

            <?php endif; ?>

            <a href="/animales/<?= $animal->getIdAnimal() ?>">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>