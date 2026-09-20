<?php

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}

$refugios = $data['refugios'] ?? [];
$estados = $data['estados'] ?? [];
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nuevo animal</title>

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
            Añadir animal
        </h1>

        <?php include "view/componentes/informacion.php"; ?>

        <form class="formulario" method="POST" enctype="multipart/form-data" action="/animales">

            <div class="grupo-formulario">
                <label class="label-animal" for="nombre">
                    Nombre
                </label>

                <input class="input" type="text" id="nombre" name="nombre" required>
            </div>

            <div class="grupo-formulario">
                <label class="label-animal" for="especie">
                    Especie
                </label>

                <input class="input" type="text" id="especie" name="especie" required>
            </div>

            <div class="grupo-formulario">
                <label class="label-animal" for="raza">
                    Raza
                </label>

                <input class="input" type="text" id="raza" name="raza" required>
            </div>

            <div class="grupo-formulario">
                <label class="label-animal" for="sexo">
                    Sexo
                </label>

                <select class="select" id="sexo" name="sexo">
                    <option value="Macho">Macho</option>
                    <option value="Hembra">Hembra</option>
                </select>
            </div>

            <div class="grupo-formulario">
                <label class="label-animal" for="edad">
                    Edad
                </label>

                <input class="input" type="number" id="edad" name="edad" min="0" required>
            </div>

            <div class="grupo-formulario">
                <label class="label-animal" for="tamano">
                    Tamaño (cm)
                </label>

                <input class="input" type="number" id="tamano" name="tamano" step="0.01" min="0" required>
            </div>

            <div class="grupo-formulario">
                <label class="label-animal" for="peso">
                    Peso (kg)
                </label>

                <input class="input" type="number" id="peso" name="peso" step="0.01" min="0" required>
            </div>

            <div class="grupo-formulario">
                <label class="label-animal" for="descripcion">
                    Descripción
                </label>

                <textarea class="textarea" id="descripcion" name="descripcion"></textarea>
            </div>

            <div class="grupo-formulario">
                <label class="label-animal" for="fotografia">
                    Fotografía
                </label>

                <input class="input" type="file" id="fotografia" name="fotografia" accept="image/*">
            </div>

            <div class="grupo-formulario">
                <label class="label-animal" for="id_estado">
                    Estado
                </label>

                <select class="select" id="id_estado" name="id_estado">

                    <?php foreach ($estados as $estado): ?>

                        <option value="<?= $estado->getIdEstado() ?>">
                            <?= $estado->getNombre() ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <?php if ($_SESSION['usuario']['tipo'] !== 3): ?>

                <div class="grupo-formulario">
                    <label class="label-animal" for="id_refugio">
                        Refugio
                    </label>

                    <select class="select" id="id_refugio" name="id_refugio">

                        <?php foreach ($refugios as $refugio): ?>

                            <option value="<?= $refugio->getIdRefugio() ?>">
                                <?= $refugio->getNombre() ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

            <?php else: ?>

                <input type="hidden" name="id_refugio" value="<?= $_SESSION['usuario']['id_refugio'] ?>">

            <?php endif; ?>

            <div class="contenedor-boton-animal">

                <button class="boton boton-primario" type="submit">
                    Añadir animal
                </button>

            </div>

        </form>

        <div class="contenedor-volver">

            <a class="boton boton-secundario" href="/animales">
                Volver
            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>