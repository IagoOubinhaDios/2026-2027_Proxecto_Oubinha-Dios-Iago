<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Lista de refugios</title>

    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/listado.css">
    <link rel="stylesheet" href="/view/css/layout.css">
    <link rel="stylesheet" href="/view/css/informacion.css">
    <link rel="stylesheet" href="/view/css/general.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    </body>

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="listado">

        <div class="cabecera-listado">

            <h1 class="titulo-pagina">

                REFUGIOS

            </h1>

        </div>

        <!-- FILTROS -->

        <form method="GET" action="/refugios">

            <input type="text" name="nombre" placeholder="Nombre">

            <input type="text" name="ciudad" placeholder="Ciudad">

            <input type="text" name="provincia" placeholder="Provincia">

            <input type="text" name="comunidad" placeholder="Comunidad">

            <button type="submit">

                Filtrar

            </button>

        </form>

        <?php include "view/componentes/informacion.php"; ?>

        <?php if (empty($data['refugios'])): ?>

            <div class="mensaje-vacio">

                No hay refugios registrados.

            </div>

        <?php else: ?>

            <div class="tarjetas-grid">

                <?php foreach ($data['refugios'] as $row): ?>

                    <article class="tarjeta-listado" onclick="window.location.href='/refugios/<?= $row->getIdRefugio() ?>'">

                        <div class="imagen-contenedor">

                            <img src="<?= $row->getFotografia()
                                ? '/uploads/' . htmlspecialchars($row->getFotografia())
                                : '/view/img/Refugio.png' ?>" alt="<?= htmlspecialchars($row->getNombre()) ?>"
                                onerror="this.src='/view/img/Refugio.png'">

                        </div>

                        <div class="nombre">

                            <?= htmlspecialchars($row->getNombre()) ?>

                        </div>

                        <div class="detalle">

                            <?= htmlspecialchars($row->getCiudad()) ?>
                            (<?= htmlspecialchars($row->getProvincia()) ?>)

                        </div>

                        <div class="detalle-secundario">

                            <?= htmlspecialchars($row->getComunidad()) ?>

                        </div>

                        <div class="detalle-secundario">

                            <strong>Teléfono:</strong>

                            <?= htmlspecialchars(
                                $row->getTelefono() ?: 'No disponible'
                            ) ?>

                        </div>

                        <div class="detalle-secundario">

                            <strong>Email:</strong>

                            <?= htmlspecialchars($row->getEmail()) ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <div class="enlaces">

            <?php if ($_SESSION['usuario']['tipo'] === 1): ?>

                <a href="/refugios/add">

                    Añadir refugio

                </a>

            <?php endif; ?>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>