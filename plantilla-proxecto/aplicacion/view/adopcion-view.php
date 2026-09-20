<?php

$adopcion = $data['adopcion'] ?? [];
$animal = $data['animal'] ?? [];
$refugio = $data['refugio'] ?? [];
$usuario = $data['usuario'] ?? [];
$estado = $data['estado'] ?? [];
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2 || ($_SESSION['usuario']['tipo'] == 3 && $_SESSION['usuario']['id_refugio'] != $animal->getIdRefugio())) {
    header("Location: /animales");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Adopción</title>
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

    <h1>Detalles de la Adopción</h1>

    <?php include "view/componentes/informacion.php"; ?>

    <p><strong>Animal:</strong> <?= $animal->getNombre(); ?></p>
    <p><strong>Refugio:</strong> <?= $refugio->getNombre(); ?></p>
    <p><strong>Usuario:</strong> <?= $usuario->getNombre(); ?></p>
    <p><strong>Estado:</strong> <?= $estado->getNombre(); ?></p>

    <p><strong>Mensaje:</strong> <?= $adopcion->getMensaje(); ?></p>
    <p><strong>Nombre:</strong> <?= $adopcion->getNombre(); ?></p>
    <p><strong>Apellidos:</strong> <?= $adopcion->getApellidos(); ?></p>
    <p><strong>Email:</strong> <?= $adopcion->getEmail(); ?></p>
    <p><strong>Teléfono:</strong> <?= $adopcion->getTelefono(); ?></p>
    <p><strong>Dirección:</strong> <?= $adopcion->getDireccion(); ?></p>
    <p><strong>Código Postal:</strong> <?= $adopcion->getCodigoPostal(); ?></p>
    <p><strong>Fecha:</strong> <?= $adopcion->getFecha(); ?></p>

    <?php if ($adopcion->getIdEstado() == 1): ?>

        <div class="acciones-adopcion">

            <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>/estado/2">
                <input type="hidden" name="_method" value="PATCH">

                <button type="submit" class="boton-secundario">
                    Aceptar adopción
                </button>
            </form>

            <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>/estado/3">
                <input type="hidden" name="_method" value="PATCH">

                <button type="submit" class="boton-secundario boton-denegar">
                    Denegar adopción
                </button>
            </form>

        </div>

    <?php endif; ?>

    <?php if ($adopcion->getIdEstado() == 2): ?>

        <div class="acciones-adopcion">

            <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>/estado/4">
                <input type="hidden" name="_method" value="PATCH">

                <button type="submit" class="boton-secundario boton-cancelar">
                    Cancelar adopción
                </button>
            </form>

        </div>

    <?php endif; ?>

    <?php if ($_SESSION['usuario']['tipo'] == 1 || ($_SESSION['usuario']['id_refugio'] == $animal->getIdRefugio() && $adopcion->getIdEstado() == 4)): ?>
        <form method="POST" action="/adopciones/<?= $adopcion->getIdAdopcion() ?>"
            onsubmit="return confirm('¿Eliminar adopción?')">
            <input type="hidden" name="_method" value="DELETE">

            <button type="submit" class="boton-secundario boton-denegar">
                Eliminar adopción
            </button>
        </form>
    <?php endif; ?>

    <a class="boton-secundario" href="<?= $_SESSION['usuario']['id_refugio'] ? '/refugios/' . $_SESSION['usuario']['id_refugio'] : '' ?>/adopciones">Volver</a>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>