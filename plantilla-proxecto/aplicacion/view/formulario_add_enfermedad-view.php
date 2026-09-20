<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}

$errores = $data ?? [];
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>
        Nueva enfermedad
    </title>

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

            Añadir enfermedad

        </h1>

        <?php include "view/componentes/informacion.php"; ?>

        <?php if (!empty($errores)): ?>

            <div class="contenedor-errores">

                <?php foreach ($errores as $error): ?>

                    <p class="texto-error">

                        <?= htmlspecialchars($error) ?>

                    </p>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <form class="formulario" method="POST" action="/enfermedades">

            <div class="grupo-formulario">

                <label for="nombre">

                    Nombre

                </label>

                <input
                    class="input"
                    type="text"
                    id="nombre"
                    name="nombre"
                    placeholder="Nombre de la enfermedad" required>

            </div>

            <div class="grupo-formulario">

                <label for="descripcion">

                    Descripción

                </label>

                <textarea
                    class="textarea"
                    id="descripcion"
                    name="descripcion"
                    placeholder="Describe la enfermedad"></textarea>

            </div>

            <div class="grupo-formulario">

                <label for="tratamiento">

                    Tratamiento

                </label>

                <textarea
                    class="textarea"
                    id="tratamiento"
                    name="tratamiento"
                    placeholder="Indica el tratamiento recomendado"></textarea>

            </div>

            <div class="grupo-formulario">

                <label for="contagiosa">

                    ¿Es contagiosa?

                </label>

                <select
                    class="select"
                    id="contagiosa"
                    name="contagiosa">

                    <option value="1">

                        Sí

                    </option>

                    <option value="0">

                        No

                    </option>

                </select>

            </div>

            <button
                type="submit"
                class="boton boton-primario">

                Añadir enfermedad

            </button>

        </form>

        <div class="contenedor-volver">

            <a
                class="boton boton-secundario"
                href="/enfermedades">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>