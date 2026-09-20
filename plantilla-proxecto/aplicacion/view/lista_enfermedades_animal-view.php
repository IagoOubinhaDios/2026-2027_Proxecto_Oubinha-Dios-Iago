<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}
$animal = $data['animal'] ?? [];
$enfermedades = $data['enfermedades'] ?? [];
    ?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Enfermedades del animal

    </title>


    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/listado.css">
    <link rel="stylesheet" href="/view/css/layout.css">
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

                Enfermedades de <?= htmlspecialchars($animal->getNombre()) ?>

            </h1>

        </div>

        <?php include "view/componentes/informacion.php"; ?>

        <?php if (empty($enfermedades)): ?>

            <div class="mensaje-vacio">

                <?= htmlspecialchars($animal->getNombre()) ?>
                no tiene enfermedades registradas ahora mismo

            </div>

        <?php else: ?>

            <div class="tarjetas-grid">

                <?php foreach ($enfermedades as $row): ?>

                    <article class="tarjeta-listado sin-imagen">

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
                                : 'Sin tratamiento'
                                ?>

                        </div>

                        <div class="detalle-secundario">

                            <strong>Contagiosa:</strong>

                            <?= $row->isContagiosa()
                                ? 'Sí'
                                : 'No' ?>

                        </div>

                        <div class="acciones-usuario">

                            <form method="POST"
                                action="/animales/<?= $animal->getIdAnimal() ?>/enfermedades/<?= $row->getIdEnfermedad() ?>"
                                onsubmit="return confirm('¿Quitar enfermedad?')">

                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit" class="boton-ver">

                                    Quitar

                                </button>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <div class="enlaces">

            <a href="/animales/<?= $animal->getIdAnimal() ?>/enfermedades/add">

                Añadir enfermedad

            </a>

            <a href="/animales/<?= $animal->getIdAnimal() ?>">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>