<?php
use model\RefugioModel;
$usuario = $data['usuario'];
if ($_SESSION['usuario']['id'] !== $usuario->getIdUsuario() && $_SESSION['usuario']['tipo'] !== 1) {
    header('/animales');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de usuario</title>
    <link rel="stylesheet" href="/view/css/usuario.css">
    <link rel="stylesheet" href="/view/css/layout.css">
    <link rel="stylesheet" href="/view/css/informacion.css">
    <link rel="stylesheet" href="/view/css/variables.css">
    <link rel="stylesheet" href="/view/css/general.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    </body>

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-usuario">

        <?php if (!$usuario): ?>

            <div class="sin-resultados">

                Usuario no encontrado

            </div>

        <?php else: ?>

            <form class="usuario-card" method="POST" action="/usuarios/<?= $usuario->getIdUsuario() ?>"
                enctype="multipart/form-data">

                <input type="hidden" name="_method" value="PUT">

                <!-- FOTO -->

                <div class="usuario-imagen">

                    <img src="<?= !empty($usuario->getFotografia())
                        ? '/uploads/' . htmlspecialchars(
                            $usuario->getFotografia()
                        )
                        : '/view/img/UsuarioGenerico.png'
                        ?>" alt="Foto usuario">

                </div>

                <?php include "view/componentes/informacion.php"; ?>

                <!-- INFO -->

                <div class="usuario-info">

                    <h1>

                        <?= htmlspecialchars(
                            $usuario->getNombreUsuario()
                        ) ?>

                    </h1>

                    <div class="usuario-datos">

                        <div class="dato">

                            <label for="nombre_usuario">
                                Nombre de usuario
                            </label>

                            <input type="text" id="nombre_usuario" name="nombre_usuario"
                                value="<?= htmlspecialchars($usuario->getNombreUsuario() ?? '') ?>">

                        </div>

                        <div class="dato">

                            <label for="nombre">
                                Nombre
                            </label>

                            <input type="text" id="nombre" name="nombre"
                                value="<?= htmlspecialchars($usuario->getNombre() ?? '') ?>">

                        </div>

                        <div class="dato">

                            <label for="apellidos">
                                Apellidos
                            </label>

                            <input type="text" id="apellidos" name="apellidos"
                                value="<?= htmlspecialchars($usuario->getApellidos() ?? '') ?>">

                        </div>

                        <div class="dato">

                            <label for="email">
                                Email
                            </label>

                            <input type="email" id="email" name="email"
                                value="<?= htmlspecialchars($usuario->getEmail()) ?>" required>

                        </div>

                        <div class="dato">

                            <label for="telefono">
                                Teléfono
                            </label>

                            <input type="tel" id="telefono" name="telefono"
                                value="<?= htmlspecialchars($usuario->getTelefono() ?? '') ?>">

                        </div>

                        <div class="dato">

                            <label for="localizacion">
                                Localización
                            </label>

                            <input type="text" id="localizacion" name="localizacion"
                                value="<?= htmlspecialchars($usuario->getLocalizacion() ?? '') ?>">

                        </div>

                        <div class="dato">

                            <label for="estado">
                                Estado
                            </label>

                            <?php if ($_SESSION['usuario']['tipo'] == 1): ?>

                                <select id="estado" name="estado">

                                    <option value="activo" <?= $usuario->getEstado() === 'activo' ? 'selected' : '' ?>>
                                        Activo
                                    </option>

                                    <option value="inactivo" <?= $usuario->getEstado() === 'inactivo' ? 'selected' : '' ?>>
                                        Inactivo
                                    </option>

                                    <option value="bloqueado" <?= $usuario->getEstado() === 'bloqueado' ? 'selected' : '' ?>>
                                        Bloqueado
                                    </option>

                                </select>

                            <?php else: ?>

                                <input type="text" value="<?= htmlspecialchars($usuario->getEstado()) ?>" readonly>

                            <?php endif; ?>

                        </div>

                        <div class="dato">

                            <label for="fecha_registro">
                                Fecha de registro
                            </label>

                            <input type="date" id="fecha_registro"
                                value="<?= date('Y-m-d', strtotime($usuario->getFechaRegistro())) ?>" readonly>

                        </div>

                        <div class="usuario-imagen">

                            <label for="fecha_registro">
                                Fotografía:
                            </label>

                            <input type="file" name="fotografia" accept="image/*">

                        </div>

                        <?php if ($usuario->getIdTipo() == 3 && $usuario->getIdRefugio()): ?>

                            <div class="dato">

                                <label for="premium">
                                    Premium
                                </label>

                                <?php if ($_SESSION['usuario']['tipo'] == 1): ?>

                                    <select id="premium" name="premium">

                                        <option value="1" <?= $usuario->getPremium() ? 'selected' : '' ?>>
                                            Sí
                                        </option>

                                        <option value="0" <?= !$usuario->getPremium() ? 'selected' : '' ?>>
                                            No
                                        </option>

                                    </select>

                                <?php else: ?>

                                    <input type="text" value="<?= $usuario->getPremium() ? 'Sí' : 'No' ?>" readonly>

                                <?php endif; ?>

                            </div>

                            <div class="dato">

                                <label for="refugio">
                                    Refugio asociado
                                </label>

                                <input type="text" id="refugio"
                                    value="<?= htmlspecialchars(RefugioModel::getById($usuario->getIdRefugio())->getNombre()) ?>" readonly>

                            </div>

                        <?php endif; ?>

                    </div>

                    <?php if (isset($_SESSION['usuario']) && ($_SESSION['usuario']['tipo'] == 1 || $_SESSION['usuario']['id'] == $usuario->getIdUsuario())): ?>

                        <button type="submit" class="boton-editar">

                            Modificar

                        </button>

                    <?php endif; ?>

                </div>

            </form>

            <!-- BOTONES -->

            <div class="acciones-usuario">

                <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']['id'] != $usuario->getIdUsuario()): ?>

                    <a href="/usuarios/<?= $usuario->getIdUsuario() ?>/mensajes/add" class="boton-mensaje">

                        Enviar mensaje

                    </a>

                <?php endif; ?>

                <?php if (
                    isset($_SESSION['usuario']) &&
                    (
                        $_SESSION['usuario']['id']
                        == $usuario->getIdUsuario()
                        ||
                        $_SESSION['usuario']['tipo']
                        == 1
                    )
                ): ?>

                    <form method="POST" action="/usuarios/<?= $usuario->getIdUsuario() ?>"
                        onsubmit="return confirm('¿Eliminar usuario?')">

                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit" class="boton-eliminar">

                            Eliminar cuenta

                        </button>

                    </form>

                <?php endif; ?>

                <a href="/usuarios" class="boton-volver">

                    Volver

                </a>

            </div>

        <?php endif; ?>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>