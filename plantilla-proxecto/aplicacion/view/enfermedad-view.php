<?php

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}

$enfermedad = $data['enfermedad'] ?? [];

$permisoModificar =
    (
        $_SESSION['usuario']['tipo'] !== 2
    );

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,
                   initial-scale=1.0">

    <title>

        <?= htmlspecialchars(
            $enfermedad->getNombre()
        ) ?>

    </title>

    <link rel="stylesheet" href="/view/css/detalle.css">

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

    <main class="detalle-enfermedad">

        <form class="formulario-enfermedad" method="POST" action="/enfermedades/<?= $enfermedad->getIdEnfermedad() ?>">

            <input type="hidden" name="_method" value="PATCH">

            <!-- ID -->
            <input type="hidden" name="id_enfermedad" value="<?= $enfermedad->getIdEnfermedad() ?>">

            <!-- TITULO -->
            <div class="titulo">

                <input type="text" name="nombre" value="<?= htmlspecialchars(
                    $enfermedad->getNombre()
                ) ?>" class="input-titulo" <?= !$permisoModificar
                     ? 'disabled'
                     : '' ?>>

            </div>

            <?php include "view/componentes/informacion.php"; ?>

            <!-- DESCRIPCION -->
            <div class="grupo-enfermedad">

                <label class="label-enfermedad">

                    Descripción

                </label>

                <textarea name="descripcion" class="textarea-enfermedad" <?= !$permisoModificar
                    ? 'disabled'
                    : '' ?>><?= htmlspecialchars(
                      $enfermedad->getDescripcion()
                  ) ?></textarea>

            </div>

            <!-- TRATAMIENTO -->
            <div class="grupo-enfermedad">

                <label class="label-enfermedad">

                    Tratamiento

                </label>

                <textarea name="tratamiento" class="textarea-enfermedad" <?= !$permisoModificar
                    ? 'disabled'
                    : '' ?>><?= htmlspecialchars(
                      $enfermedad->getTratamiento()
                  ) ?></textarea>

            </div>

            <!-- CONTAGIOSA -->
            <div class="grupo-enfermedad">

                <label class="label-enfermedad">

                    Contagiosa

                </label>

                <select name="contagiosa" class="input-enfermedad" <?= !$permisoModificar
                    ? 'disabled'
                    : '' ?>>

                    <option value="1" <?= $enfermedad->isContagiosa()
                        ? 'selected'
                        : '' ?>>

                        Sí

                    </option>

                    <option value="0" <?= !$enfermedad->isContagiosa()
                        ? 'selected'
                        : '' ?>>

                        No

                    </option>

                </select>

            </div>

            <!-- BOTON -->
            <?php if ($permisoModificar): ?>

                <div class="contenedor-boton">

                    <button type="submit" class="boton-enfermedad">

                        Modificar

                    </button>

                </div>

            <?php endif; ?>

        </form>

        <?php if ($_SESSION['usuario']['tipo'] === 1): ?>

            <form method="POST" action="/enfermedades/<?= $enfermedad->getIdEnfermedad() ?>"
                onsubmit="return confirm('¿Eliminar enfermedad?')">

                <input type="hidden" name="_method" value="DELETE">

                <button type="submit" class="boton-secundario boton-denegar">

                    Eliminar

                </button>

            </form>

        <?php endif; ?>

        <!-- VOLVER -->
        <a class="boton-secundario" href="/enfermedades">

            Volver

        </a>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>