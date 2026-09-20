<?php
if ($_SESSION['usuario']['tipo'] !== 1) {
    header('Location: /animales');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Lista de usuarios

    </title>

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

    <main class="contenedor-usuarios">

        <h1>

            USUARIOS

        </h1>

        <!-- FILTROS -->

        <form method="GET" action="/usuarios" class="formulario-filtros">

            <input type="text" name="nombre" placeholder="Nombre" value="<?= htmlspecialchars(
                $_GET['nombre'] ?? ''
            ) ?>">

            <input type="text" name="apellidos" placeholder="Apellidos" value="<?= htmlspecialchars(
                $_GET['apellidos'] ?? ''
            ) ?>">

            <input type="text" name="email" placeholder="Email" value="<?= htmlspecialchars(
                $_GET['email'] ?? ''
            ) ?>">

            <input type="text" name="telefono" placeholder="Teléfono" value="<?= htmlspecialchars(
                $_GET['telefono'] ?? ''
            ) ?>">

            <input type="text" name="localizacion" placeholder="Localización" value="<?= htmlspecialchars(
                $_GET['localizacion'] ?? ''
            ) ?>">

            <!-- TIPO -->

            <select name="id_tipo">

                <option value="">

                    Todos los tipos

                </option>

                <option value="1" <?= (
                    ($_GET['id_tipo'] ?? '')
                    == '1'
                )
                    ? 'selected'
                    : ''
                    ?>>

                    Administrador

                </option>

                <option value="2" <?= (
                    ($_GET['id_tipo'] ?? '')
                    == '2'
                )
                    ? 'selected'
                    : ''
                    ?>>

                    Usuario

                </option>

                <option value="3" <?= (
                    ($_GET['id_tipo'] ?? '')
                    == '3'
                )
                    ? 'selected'
                    : ''
                    ?>>

                    Refugio

                </option>

            </select>

            <!-- ESTADO -->

            <select name="estado">

                <option value="">

                    Todos los estados

                </option>

                <option value="activo" <?= (
                    ($_GET['estado'] ?? '')
                    == 'activo'
                )
                    ? 'selected'
                    : ''
                    ?>>

                    Activo

                </option>

                <option value="inactivo" <?= (
                    ($_GET['estado'] ?? '')
                    == 'inactivo'
                )
                    ? 'selected'
                    : ''
                    ?>>

                    Inactivo

                </option>

                <option value="bloqueado" <?= (
                    ($_GET['estado'] ?? '')
                    == 'bloqueado'
                )
                    ? 'selected'
                    : ''
                    ?>>

                    Bloqueado

                </option>

            </select>

            <button type="submit">

                Filtrar

            </button>

        </form>

        <?php include "view/componentes/informacion.php"; ?>

        <!-- GRID -->

        <section class="tarjetas-grid">

            <?php if (empty($data['usuarios'])): ?>

                <div class="sin-resultados">

                    No hay usuarios

                </div>

            <?php else: ?>

                <?php foreach ($data['usuarios'] as $usuario): ?>

                    <article class="tarjeta-listado">

                        <div class="imagen-contenedor">

                            <img src="<?= !empty($usuario->getFotografia())
                                ? '/uploads/' . htmlspecialchars($usuario->getFotografia())
                                : '/view/img/UsuarioGenerico.png' ?>" alt="Usuario">

                        </div>

                        <h2 class="nombre">
                            <?= htmlspecialchars($usuario->getNombreUsuario()) ?>
                        </h2>

                        <p class="detalle">
                            <strong>Nombre:</strong>
                            <?= htmlspecialchars($usuario->getNombre() ?? 'Sin nombre') ?>
                        </p>

                        <p class="detalle">
                            <strong>Apellidos:</strong>
                            <?= htmlspecialchars($usuario->getApellidos() ?? 'Sin apellidos') ?>
                        </p>

                        <p class="detalle-secundario">
                            <strong>Email:</strong>
                            <?= htmlspecialchars($usuario->getEmail()) ?>
                        </p>

                        <div class="acciones-usuario">

                            <a class="boton-ver" href="/usuarios/<?= $usuario->getIdUsuario() ?>">

                                Ver perfil

                            </a>

                            <?php if (
                                isset($_SESSION['usuario']) &&
                                $_SESSION['usuario']['id'] != $usuario->getIdUsuario()
                            ): ?>

                                <a class="boton-mensaje" href="/usuarios/<?= $usuario->getIdUsuario() ?>/mensajes/add">

                                    Mensaje

                                </a>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>