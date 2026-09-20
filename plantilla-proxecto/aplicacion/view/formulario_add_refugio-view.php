<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nuevo refugio</title>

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

    <main class="contenedor">

        <h1 class="titulo-pagina">

            Añadir refugio

        </h1>

        <?php include "view/componentes/informacion.php"; ?>

        <form class="formulario"
            method="POST"
            action="/refugios"
            enctype="multipart/form-data">

            <div class="grupo-formulario">

                <label for="nombre">

                    Nombre del refugio

                </label>

                <input class="input"
                    id="nombre"
                    type="text"
                    name="nombre"
                    required>

            </div>

            <div class="grupo-formulario">

                <label for="descripcion">

                    Descripción

                </label>

                <textarea class="textarea"
                    id="descripcion"
                    name="descripcion"></textarea>

            </div>

            <div class="grupo-formulario">

                <label for="email">

                    Correo electrónico

                </label>

                <input class="input"
                    id="email"
                    type="email"
                    name="email"
                    required>

            </div>

            <div class="grupo-formulario">

                <label for="telefono">

                    Teléfono

                </label>

                <input class="input"
                    id="telefono"
                    type="text"
                    name="telefono">

            </div>

            <div class="grupo-formulario">

                <label for="direccion">

                    Dirección

                </label>

                <input class="input"
                    id="direccion"
                    type="text"
                    name="direccion"
                    required>

            </div>

            <div class="grupo-formulario">

                <label for="ciudad">

                    Ciudad

                </label>

                <input class="input"
                    id="ciudad"
                    type="text"
                    name="ciudad"
                    required>

            </div>

            <div class="grupo-formulario">

                <label for="provincia">

                    Provincia

                </label>

                <input class="input"
                    id="provincia"
                    type="text"
                    name="provincia"
                    required>

            </div>

            <div class="grupo-formulario">

                <label for="comunidad">

                    Comunidad autónoma

                </label>

                <input class="input"
                    id="comunidad"
                    type="text"
                    name="comunidad"
                    required>

            </div>

            <div class="grupo-formulario">

                <label for="fotografia">

                    Fotografía

                </label>

                <input class="input"
                    id="fotografia"
                    type="file"
                    name="fotografia"
                    accept="image/*">

            </div>

            <?php if (!empty($errores)): ?>

                <div class="contenedor-errores">

                    <?php foreach ($errores as $error): ?>

                        <p class="texto-error">

                            <?= htmlspecialchars($error) ?>

                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <button class="boton boton-primario" type="submit">

                Crear refugio

            </button>

        </form>

        <div class="contenedor-volver">

            <a class="boton boton-secundario"
                href="/refugios">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>