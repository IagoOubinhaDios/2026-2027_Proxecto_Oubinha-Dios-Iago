<?php

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}

$enfermedades =
    $data['enfermedades'] ?? [];

$errores =
    $data['errores'] ?? [];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>
        Añadir enfermedad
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

            Añadir enfermedad al animal

        </h1>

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

        <form class="formulario"
            method="POST"
            action="/animales/<?= $data['id_animal'] ?>/enfermedades">

            <div class="grupo-formulario">

                <label for="id_enfermedad">

                    Enfermedad

                </label>

                <select id="id_enfermedad"
                    name="id_enfermedad"
                    class="select">

                    <?php foreach ($enfermedades as $enfermedad): ?>

                        <option value="<?= $enfermedad->getIdEnfermedad() ?>">

                            <?= htmlspecialchars($enfermedad->getNombre()) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="grupo-formulario">

                <label for="estado">

                    Estado

                </label>

                <input class="input"
                    type="text"
                    id="estado"
                    name="estado" required>

            </div>

            <div class="grupo-formulario">

                <label for="observaciones">

                    Observaciones

                </label>

                <textarea class="textarea"
                    id="observaciones"
                    name="observaciones"></textarea>

            </div>

            <button type="submit" class="boton boton-primario">

                Añadir enfermedad

            </button>

        </form>

        <div class="contenedor-volver">

            <a class="boton boton-secundario"
                href="/animales/<?= $data['id_animal'] ?>/enfermedades">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>