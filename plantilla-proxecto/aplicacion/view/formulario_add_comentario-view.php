<?php

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 3) {
    header("Location: /animales");
    exit();
}

$animal = $data['animal'] ?? [];
$id_usuario = $_SESSION['usuario']['id'] ?? null;
$errores = $data['errores'] ?? [];
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nuevo comentario</title>

    <link rel="stylesheet" href="/view/css/formulario.css">
    <link rel="stylesheet" href="/view/css/layout.css">
    <link rel="stylesheet" href="/view/css/informacion.css">
    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/general.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <div class="contenedor">

        <h1 class="titulo">
            Añadir comentario
        </h1>

        <?php include "view/componentes/informacion.php"; ?>

        <div class="tarjeta">

            <div class="imagen-cuadrada">

                <img class="imagen-animal" src="/uploads/<?= $animal->getFotografia() ?>"
                    onerror="this.src='/view/img/LogoPawtnersFurever2.png'">

            </div>

            <div class="nombre">

                <?= $animal->getNombre() ?>

            </div>

        </div>

        <form class="formulario" method="POST" action="/animales/<?= $animal->getIdAnimal() ?>/comentarios">

            <div class="grupo-formulario">

                <label class="label" for="contenido">
                    Comentario
                </label>

                <textarea id="contenido" name="contenido" class="textarea"
                    placeholder="Escribe aquí tu comentario..." required></textarea>

            </div>

            <div class="grupo-formulario">

                <label class="label" for="puntuacion">
                    Puntuación (1-5)
                </label>

                <input type="number" id="puntuacion" name="puntuacion" min="0" max="5" class="input">

            </div>

            <?php if (!empty($errores)): ?>

                <div class="contenedor-errores">

                    <?php foreach ($errores as $error): ?>

                        <p class="texto-error">

                            <?= $error ?>

                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="contenedor-boton">

                <button type="submit" class="boton boton-primario">
                    Enviar comentario
                </button>

            </div>

        </form>

        <div class="contenedor-volver">

            <a class="boton boton-secundario" href="/animales/<?= $animal->getIdAnimal() ?>/comentarios">
                Volver
            </a>

        </div>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>