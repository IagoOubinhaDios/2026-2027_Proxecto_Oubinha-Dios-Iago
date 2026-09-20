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

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de enfermedades</title>

    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/listado.css">
    <link rel="stylesheet" href="/view/css/layout.css">
    <link rel="stylesheet" href="/view/css/general.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="listado">

        <div class="cabecera-listado">

            <h1 class="titulo-pagina">

                ENFERMEDADES

            </h1>

        </div>

        <!-- FILTROS -->

        <form method="GET" action="/enfermedades">

            <input type="hidden" name="controller" value="EnfermedadController">

            <input type="hidden" name="action" value="index">

            <input type="text" name="nombre" placeholder="Nombre">

            <input type="text" name="tratamiento" placeholder="Tratamiento">

            <select name="contagiosa">

                <option value="">
                    Todas
                </option>

                <option value="1">
                    Contagiosas
                </option>

                <option value="0">
                    No contagiosas
                </option>

            </select>

            <button type="submit">

                Filtrar

            </button>

        </form>

        <?php include "view/componentes/informacion.php"; ?>

        <?php if (empty($data['enfermedades'])): ?>

            <div class="mensaje-vacio">

                No hay enfermedades con esos filtros

            </div>

        <?php else: ?>

            <div class="tarjetas-grid">

                <?php foreach ($data['enfermedades'] as $row): ?>

                    <article class="tarjeta-listado"
                        onclick="window.location.href='/enfermedades/<?= $row->getIdEnfermedad() ?>'">

                        <div class="nombre">

                            <?= htmlspecialchars($row->getNombre()) ?>

                        </div>

                        <div class="detalle">

                            <?= htmlspecialchars($row->getDescripcion()) ?>

                        </div>

                        <div class="detalle-secundario">

                            <strong>Tratamiento:</strong>

                            <?php
                            $tratamiento = trim(
                                $row->getTratamiento() ?? ''
                            );
                            ?>

                            <?= $tratamiento !== ''
                                ? htmlspecialchars($tratamiento)
                                : 'Sin tratamiento' ?>

                        </div>

                        <div class="detalle-secundario">

                            <strong>Contagiosa:</strong>

                            <?= $row->isContagiosa()
                                ? 'Sí'
                                : 'No' ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <div class="enlaces">

            <a href="/enfermedades/add">

                Añadir enfermedad

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>