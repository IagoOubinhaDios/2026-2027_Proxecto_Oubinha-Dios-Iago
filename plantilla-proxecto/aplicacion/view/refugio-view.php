<?php
use model\UsuarioModel;
$registro = $data[0];

$refugio = $registro['refugio'];
$totalAnimales = $registro['total_animales'];
$usuario = UsuarioModel::getByIdRefugio((int) $refugio->getIdRefugio());

$permisoModificar =
    $_SESSION['usuario']['tipo'] == 1 || $_SESSION['usuario']['id_refugio'] == $refugio->getIdRefugio()
    ? ''
    : 'disabled';
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Refugio</title>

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

    <div class="refugio">

        <img class="imagen-refugio"
            src="<?= $refugio->getFotografia() ? '/uploads/' . $refugio->getFotografia() : '/view/img/Refugio.png' ?>"
            onerror="this.src='/view/img/Refugio.png'">

        <!-- UPDATE -->

        <form class="formulario-refugio" method="POST" action="/refugios/<?= $refugio->getIdRefugio() ?>"
            enctype="multipart/form-data">

            <input type="hidden" name="_method" value="PUT">

            <!-- NOMBRE -->

            <div class="titulo">

                <input type="text" name="nombre" value="<?= $refugio->getNombre() ?>" class="input-titulo"
                    <?= $permisoModificar ? 'disabled' : '' ?>>

            </div>

            <div class="grupo-refugio">

                <label for="ciudad">
                    Ciudad:
                </label>

                <input id="ciudad" type="text" name="ciudad" value="<?= htmlspecialchars($refugio->getCiudad()) ?>"
                    <?= $permisoModificar ?>>
            </div>

            <div class="grupo-refugio">

                <label for="provincia">
                    Provincia:
                </label>

                <input id="provincia" type="text" name="provincia"
                    value="<?= htmlspecialchars($refugio->getProvincia()) ?>" <?= $permisoModificar ?>>
            </div>

            <div class="grupo-refugio">

                <label for="direccion">
                    Dirección:
                </label>

                <input id="direccion" type="text" name="direccion"
                    value="<?= htmlspecialchars($refugio->getDireccion()) ?>" <?= $permisoModificar ?>>
            </div>

            <div class="grupo-refugio">

                <label for="email">
                    Correo electrónico:
                </label>

                <input id="email" type="email" name="email" value="<?= htmlspecialchars($refugio->getEmail()) ?>"
                    <?= $permisoModificar ?>>
            </div>

            <div class="grupo-refugio">

                <label for="telefono">
                    Teléfono:
                </label>

                <input id="telefono" type="text" name="telefono"
                    value="<?= htmlspecialchars($refugio->getTelefono()) ?>" <?= $permisoModificar ?>>
            </div>

            <div class="grupo-refugio">

                <label for="comunidad">
                    Comunidad autónoma:
                </label>

                <input id="comunidad" type="text" name="comunidad"
                    value="<?= htmlspecialchars($refugio->getComunidad()) ?>" <?= $permisoModificar ?>>
            </div>

            <div class="grupo-refugio">

                <label for="fotografia">
                    Fotografía:
                </label>

                <input id="fotografia" type="file" name="fotografia" accept="image/*" <?= $permisoModificar ?>>
            </div>

            <div class="grupo-refugio">

                <label for="descripcion">
                    Descripción:
                </label>

                <textarea id="descripcion" name="descripcion" <?= $permisoModificar ?>><?= htmlspecialchars($refugio->getDescripcion()) ?></textarea>
            </div>

            <div class="grupo-refugio">

                <label>
                    Total de animales:
                </label>

                <p>
                    <?= $totalAnimales ?>
                </p>

            </div>

            <?php if ($_SESSION['usuario']['tipo'] == 1 || $_SESSION['usuario']['id_refugio'] == $refugio->getIdRefugio()): ?>

                <button type="submit">
                    Modificar
                </button>

            <?php endif; ?>

        </form>

        <!-- ENLACES -->

        <div>

            <a href="/animales?id_refugio=<?= $refugio->getIdRefugio() ?>">
                Ver animales
            </a>

            <a href="/refugios">
                Volver
            </a>

            <!-- DELETE -->
            <?php if ($_SESSION['usuario']['tipo'] == 1): ?>

                <form method="POST" action="/refugios/<?= $refugio->getIdRefugio() ?>">

                    <input type="hidden" name="_method" value="DELETE">

                    <button type="submit">
                        Borrar refugio
                    </button>

                </form>

            <?php endif; ?>

            <!-- Si es refugio con plan premium y no se lo está mandando a sí mismo-->
            <?php if (
                $usuario && ($_SESSION['usuario']['tipo'] === 1 || $_SESSION['usuario']['tipo'] === 2 ||
                    ($_SESSION['usuario']['tipo'] === 3 && $_SESSION['usuario']['premium'] === true
                        && $refugio->getIdRefugio() !== $_SESSION['usuario']['id_refugio']))
            ): ?>
                <a class="boton-secundario-refugio" href="/usuarios/<?= $usuario->getIdUsuario() ?>/mensajes/add">
                    Mandar mensaje

                </a>
            <?php endif; ?>

        </div>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>