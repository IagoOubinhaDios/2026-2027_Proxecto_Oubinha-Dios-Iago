<?php

$errores = $data['errores'] ?? [];
$refugios = $data['refugios'] ?? [];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Nuevo usuario

    </title>

    <link rel="stylesheet" href="/view/css/formulario.css">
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

    <main class="contenedor">

        <h1 class="titulo-pagina">

            Crear usuario

        </h1>

        <?php include "view/componentes/informacion.php"; ?>

        <form method="POST"
            action="/usuarios"
            enctype="multipart/form-data"
            class="formulario">

            <!-- NOMBRE USUARIO -->

            <div class="grupo-formulario">

                <label for="nombre_usuario">

                    Nombre de usuario

                </label>

                <input class="input"
                    type="text"
                    id="nombre_usuario"
                    name="nombre_usuario"
                    required>

            </div>

            <!-- NOMBRE -->

            <div class="grupo-formulario">

                <label for="nombre">

                    Nombre

                </label>

                <input class="input"
                    type="text"
                    id="nombre"
                    name="nombre">

            </div>

            <!-- APELLIDOS -->

            <div class="grupo-formulario">

                <label for="apellidos">

                    Apellidos

                </label>

                <input class="input"
                    type="text"
                    id="apellidos"
                    name="apellidos">

            </div>

            <!-- EMAIL -->

            <div class="grupo-formulario">

                <label for="email">

                    Email

                </label>

                <input class="input"
                    type="email"
                    id="email"
                    name="email"
                    required>

            </div>

            <!-- CONTRASEÑA -->

            <div class="grupo-formulario">

                <label for="contrasena">

                    Contraseña

                </label>

                <input class="input"
                    type="password"
                    id="contrasena"
                    name="contrasena"
                    required>

            </div>

            <!-- TELEFONO -->

            <div class="grupo-formulario">

                <label for="telefono">

                    Teléfono

                </label>

                <input class="input"
                    type="text"
                    id="telefono"
                    name="telefono">

            </div>

            <!-- LOCALIZACION -->

            <div class="grupo-formulario">

                <label for="localizacion">

                    Localización

                </label>

                <input class="input"
                    type="text"
                    id="localizacion"
                    name="localizacion">

            </div>

            <!-- TIPO -->

            <div class="grupo-formulario">

                <label for="id_tipo">

                    Tipo de usuario

                </label>

                <select class="select"
                    name="id_tipo"
                    id="id_tipo"
                    required>

                    <option value="2">

                        Usuario

                    </option>

                    <option value="3">

                        Refugio

                    </option>

                </select>

            </div>

            <!-- FOTO -->

            <div class="grupo-formulario">

                <label for="fotografia">

                    Fotografía

                </label>

                <input class="input"
                    type="file"
                    id="fotografia"
                    name="fotografia"
                    accept="image/*">

            </div>

            <!-- REFUGIO -->

            <div class="grupo-formulario"
                id="campo-refugio"
                style="display: none;">

                <label for="id_refugio">

                    Refugio asociado

                </label>

                <select class="select"
                    name="id_refugio"
                    id="id_refugio">

                    <?php foreach ($refugios as $refugio): ?>

                        <option value="<?= $refugio->getIdRefugio() ?>">

                            <?= htmlspecialchars(
                                $refugio->getNombre()
                            ) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <?php if (!empty($errores)): ?>

                <div class="contenedor-errores">

                    <?php foreach ($errores as $error): ?>

                        <p class="texto-error">

                            <?= htmlspecialchars($error) ?>

                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <button type="submit"
                class="boton boton-primario">

                Crear usuario

            </button>

        </form>

        <div class="contenedor-volver">

            <a href="/login"
                class="boton boton-secundario">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

    <script>

        const tipoUsuario =
            document.getElementById('id_tipo');

        const campoRefugio =
            document.getElementById('campo-refugio');

        function toggleRefugio() {

            if (tipoUsuario.value === '3') {

                campoRefugio.style.display = 'flex';

            } else {

                campoRefugio.style.display = 'none';
            }
        }

        tipoUsuario.addEventListener(
            'change',
            toggleRefugio
        );

        toggleRefugio();

    </script>

</body>

</html>