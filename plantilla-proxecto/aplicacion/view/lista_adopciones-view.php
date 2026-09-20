<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}

$adopciones = $data['adopciones'] ?? [];
$estados = $data['estados'] ?? [];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de adopciones</title>

    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/listado.css">
    <link rel="stylesheet" href="/view/css/layout.css">
    <link rel="stylesheet" href="/view/css/informacion.css">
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

                ADOPCIONES

            </h1>

        </div>

        <?php include "view/componentes/informacion.php"; ?>

        <?php if (empty($adopciones)): ?>

            <div class="mensaje-vacio">
                No hay solicitudes de adopción registradas.
            </div>

        <?php else: ?>

            <div class="tarjetas-grid">

                <?php foreach ($adopciones as $row): ?>

                    <article class="tarjeta-listado"
                        onclick="window.location.href='/adopciones/<?= (int) $row['id_adopcion'] ?>'">

                        <div class="imagen-contenedor">

                            <img src="<?= htmlspecialchars(
                                !empty($row['fotografia'])
                                ? '/uploads/' . $row['fotografia']
                                : '/view/img/LogoPawtnersFurever2.png'
                            ) ?>" alt="Fotografía del animal"
                                onerror="this.onerror=null;this.src='/view/img/LogoPawtnersFurever2.png';">

                        </div>

                        <div class="nombre">

                            <?= htmlspecialchars($row['animal_nombre']) ?>

                        </div>

                        <div class="detalle">

                            <?= htmlspecialchars($row['especie']) ?>
                            -
                            <?= htmlspecialchars($row['raza']) ?>

                        </div>

                        <div class="detalle-secundario">

                            <strong>Adoptante:</strong>

                            <?= htmlspecialchars($row['nombre']) ?>
                            <?= htmlspecialchars($row['apellidos']) ?>

                        </div>

                        <div class="detalle-secundario">

                            <strong>Estado:</strong>

                            <?= isset($row['id_estado'])
                                ? htmlspecialchars($estados[$row['id_estado'] - 1]->getNombre())
                                : 'Ver detalles' ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <div class="enlaces">

            <a href="/animales">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>