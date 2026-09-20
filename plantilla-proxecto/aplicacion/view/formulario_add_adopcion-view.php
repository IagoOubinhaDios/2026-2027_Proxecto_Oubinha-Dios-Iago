<?php

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 3) {
    header("Location: /animales");
    exit();
}

$animal = $data['animal'] ?? [];
$errores = $data['errores'] ?? [];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nueva adopción</title>

    <link rel="stylesheet" href="/view/css/formulario.css">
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

    <main class="contenedor-grande">

        <h1 class="titulo-pagina">
            Solicitud de adopción
        </h1>

        <div class="tarjeta-animal">

            <div class="imagen-cuadrada">

                <img class="imagen-animal"
                    src="/uploads/<?= $animal->getFotografia() ?>"
                    onerror="this.src='/view/img/LogoPawtnersFurever2.png'">

            </div>

            <div class="info-animal">

                <div class="nombre-animal">

                    <?= $animal->getNombre() ?>

                </div>

                <div class="detalle-animal">

                    <?= $animal->getEspecie() ?> - <?= $animal->getRaza() ?>

                </div>

                <div class="detalle-animal">

                    <?= $animal->getEdad() ?> años

                </div>

                <div class="detalle-animal">

                    <?= $animal->getSexo() ?>

                </div>

            </div>

        </div>

        <?php include "view/componentes/informacion.php"; ?>

        <?php if (!empty($errores)): ?>

            <div class="contenedor-errores">

                <?php foreach ($errores as $error): ?>

                    <p class="texto-error">

                        <?= $error ?>

                    </p>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <form class="formulario" method="POST" action="/adopciones">

            <input type="hidden"
                name="id_animal"
                value="<?= $animal->getIdAnimal() ?>">

            <div class="grupo-formulario">

                <label for="mensaje">

                    ¿Por qué te has decidido por este animal?

                </label>

                <textarea class="textarea"
                    id="mensaje"
                    name="mensaje"
                    placeholder="Escribe aquí tu mensaje..."></textarea>

            </div>

            <div class="grupo-formulario">

                <label for="nombre">

                    Nombre

                </label>

                <input class="input"
                    type="text"
                    id="nombre"
                    name="nombre"
                    placeholder="Introduce tu nombre" required>

            </div>

            <div class="grupo-formulario">

                <label for="apellidos">

                    Apellidos

                </label>

                <input class="input"
                    type="text"
                    id="apellidos"
                    name="apellidos"
                    placeholder="Introduce tus apellidos" required>

            </div>

            <div class="grupo-formulario">

                <label for="email">

                    Correo electrónico

                </label>

                <input class="input"
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Introduce tu correo electrónico" required>

            </div>

            <div class="grupo-formulario">

                <label for="telefono">

                    Teléfono

                </label>

                <input class="input"
                    type="text"
                    id="telefono"
                    name="telefono"
                    placeholder="Introduce tu teléfono" required>

            </div>

            <div class="grupo-formulario">

                <label for="direccion">

                    Dirección

                </label>

                <input class="input"
                    type="text"
                    id="direccion"
                    name="direccion"
                    placeholder="Introduce tu dirección" required>

            </div>

            <div class="grupo-formulario">

                <label for="codigo_postal">

                    Código postal

                </label>

                <input class="input"
                    type="text"
                    id="codigo_postal"
                    name="codigo_postal"
                    placeholder="Introduce tu código postal" required>

            </div>

            <div class="grupo-formulario">

                <label for="fecha">

                    Fecha y hora

                </label>

                <input class="input"
                    type="datetime-local"
                    id="fecha"
                    name="fecha" required>

            </div>

            <button type="submit" class="boton boton-primario">

                Enviar adopción

            </button>

        </form>

        <div class="contenedor-volver">

            <a class="boton boton-secundario"
                href="/animales/<?= $animal->getIdAnimal() ?>">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>