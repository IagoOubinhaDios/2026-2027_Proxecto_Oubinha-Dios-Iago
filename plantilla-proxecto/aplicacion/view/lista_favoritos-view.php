<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 3) {
    header("Location: /animales");
    exit();
}

$animales = $data['animales'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Favoritos</title>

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

                MIS FAVORITOS

            </h1>

        </div>

        <?php include "view/componentes/informacion.php"; ?>

        <?php if (empty($animales)): ?>

            <div class="mensaje-vacio">

                No tienes animales favoritos todavía.

            </div>

        <?php else: ?>

            <div class="tarjetas-grid">

                <?php foreach ($animales as $row): ?>

                    <article
                        class="tarjeta-listado"
                        onclick="window.location.href='/animales/<?= $row->getIdAnimal() ?>'">

                        <div class="imagen-contenedor">

                            <img
                                src="<?= !empty($row->getFotografia())
                                    ? '/uploads/' . htmlspecialchars($row->getFotografia())
                                    : '/view/img/LogoPawtnersFurever2.png' ?>"
                                alt="Fotografía del animal"
                                onerror="this.onerror=null;this.src='/view/img/LogoPawtnersFurever2.png';">

                        </div>

                        <div class="nombre">

                            <?= htmlspecialchars($row->getNombre()) ?>

                        </div>

                        <div class="detalle">

                            <?= htmlspecialchars($row->getEspecie()) ?>
                            -
                            <?= htmlspecialchars($row->getRaza()) ?>

                        </div>

                        <div class="detalle-secundario">

                            <strong>Edad:</strong>

                            <?= htmlspecialchars($row->getEdad()) ?>
                            años

                        </div>

                        <div class="detalle-secundario">

                            <strong>Sexo:</strong>

                            <?= htmlspecialchars($row->getSexo()) ?>

                        </div>

                        <div class="acciones-usuario">

                            <form
                                method="POST"
                                action="/animales/<?= $row->getIdAnimal() ?>/favorito"
                                onclick="event.stopPropagation();"
                                onsubmit="return confirm('¿Quitar de favoritos?')">

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE">

                                <button
                                    type="submit"
                                    class="boton-ver">

                                    Quitar de favoritos

                                </button>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>