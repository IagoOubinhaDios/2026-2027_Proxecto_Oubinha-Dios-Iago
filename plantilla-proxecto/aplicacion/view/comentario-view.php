<?php
$comentario = $data['comentario'] ?? [];
$animal = $data['animal'] ?? [];
$usuario = $data['usuario'] ?? [];

$permisoModificar = $_SESSION['usuario']['tipo'] == 1 || $_SESSION['usuario']['id'] == $usuario->getIdUsuario();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Comentario</title>

    <link rel="stylesheet" href="/view/css/layout.css">

    <link rel="stylesheet" href="/view/css/detalle.css">

    <link rel="stylesheet" href="/view/css/informacion.css">
    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/general.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <div class="contenedor-comentario">

        <h1 class="titulo-comentario">

            Comentario de
            <?= $usuario->getNombreUsuario() ?>

        </h1>
        
        <?php include "view/componentes/informacion.php"; ?>

        <div class="tarjeta-animal-comentario">

            <div class="imagen-animal-comentario-contenedor">

                <img class="imagen-animal-comentario" src="/uploads/<?= $animal->getFotografia() ?>">

            </div>

            <div class="nombre-animal-comentario">

                <?= $animal->getNombre() ?>

            </div>

        </div>

        <form class="formulario-comentario" method="POST" action="/animales/<?= $comentario->getIdAnimal() ?>/comentarios/<?= $comentario->getIdComentario() ?>">

            <input type="hidden" name="_method" value="PUT">

            <div class="grupo-formulario-comentario">

                <label class="label-comentario">

                    Comentario

                </label>

                <textarea name="contenido" class="textarea-comentario" <?= !$permisoModificar ? 'disabled' : '' ?>
            ><?= $comentario->getContenido() ?></textarea>

            </div>

            <div class="grupo-formulario-comentario">

                <label class="label-comentario">

                    Puntuación

                </label>

                <input type="number" name="puntuacion" min="0" max="5" class="input-comentario"
                    value="<?= $comentario->getPuntuacion() ?>" <?= !$permisoModificar ? 'disabled' : '' ?>
                >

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

            <form method="POST" action="/animales/<?= $comentario->getIdAnimal() ?>/comentarios/<?= $comentario->getIdComentario() ?>">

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

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>