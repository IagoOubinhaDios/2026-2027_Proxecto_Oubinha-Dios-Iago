<?php
$animales = $data['animales'] ?? [];
$refugios = $data['refugios'] ?? [];
$estados = $data['estados'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de animales</title>
    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/listado.css">
    <link rel="stylesheet" href="/view/css/layout.css">
    <!-- <link rel="stylesheet" href="/view/css/informacion.css"> -->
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

                ANIMALES

            </h1>

        </div>

        <?php include "view/componentes/informacion.php"; ?>

        <form method="GET" action="/animales">

            <!-- Nombre -->
            <input type="text" name="nombre" placeholder="Nombre">

            <!-- Especie -->
            <input type="text" name="especie" placeholder="Especie">

            <!-- Raza -->
            <input type="text" name="raza" placeholder="Raza">

            <!-- Sexo -->
            <select name="sexo">

                <option value="">

                    Todos los sexos

                </option>

                <option value="macho">

                    Macho

                </option>

                <option value="hembra">

                    Hembra

                </option>

            </select>

            <!-- Edad mínima -->
            <input type="number" name="edad_min" placeholder="Edad mínima" min="0">

            <!-- Edad máxima -->
            <input type="number" name="edad_max" placeholder="Edad máxima" min="0">

            <!-- Tamaño mínimo -->
            <input type="number" step="0.01" name="tamano_min" placeholder="Tamaño mínimo" min="0">

            <!-- Tamaño máximo -->
            <input type="number" step="0.01" name="tamano_max" placeholder="Tamaño máximo" min="0">

            <!-- Peso mínimo -->
            <input type="number" step="0.01" name="peso_min" placeholder="Peso mínimo" min="0">

            <!-- Peso máximo -->
            <input type="number" step="0.01" name="peso_max" placeholder="Peso máximo" min="0">

            <!-- Estado -->
            <select name="id_estado">

                <option value="">

                    Todos los estados

                </option>

                <?php foreach ($estados as $estado): ?>

                    <option value="<?= $estado->getIdEstado() ?>">

                        <?= $estado->getNombre() ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <!-- Refugio -->
            <select name="id_refugio">

                <option value="">

                    Todos los refugios

                </option>

                <?php foreach ($refugios as $refugio): ?>

                    <option value="<?= $refugio->getIdRefugio() ?>">

                        <?= $refugio->getNombre() ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">

                Filtrar

            </button>

        </form>

        <div class="tarjetas-grid">

            <?php foreach ($animales as $row): ?>

                <article class="tarjeta-listado"
                    onclick="window.location.href='/animales/<?= $row->getIdAnimal() ?>'">

                    <div class="imagen-contenedor">

                        <img
                            src="<?= htmlspecialchars(
                                !empty($row->getFotografia())
                                    ? '/uploads/' . $row->getFotografia()
                                    : '/view/img/LogoPawtnersFurever2.png'
                            ) ?>"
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

                        Edad:
                        <?= htmlspecialchars($row->getEdad()) ?>
                        años

                    </div>

                    <div class="detalle-secundario">

                        Sexo:
                        <?= htmlspecialchars($row->getSexo()) ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <?php if (
            isset($_SESSION['usuario']) &&
            ($_SESSION['usuario']['tipo'] == 1 ||
             $_SESSION['usuario']['tipo'] == 3)
        ): ?>

            <div class="enlaces">

                <a href="/animales/add">

                    Añadir nuevo animal

                </a>

            </div>

        <?php endif; ?>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>