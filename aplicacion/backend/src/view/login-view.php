<?php

if (isset($_SESSION['usuario'])) {
    header("Location: /animales");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="/css/fuentes.css">
    <link rel="stylesheet" href="/css/variables.css">
    <link rel="stylesheet" href="/css/layout.css">
    <link rel="stylesheet" href="/css/general.css">
    <link rel="stylesheet" href="/css/login.css">
    <link rel="stylesheet" href="/css/mensajes.css">
    <link rel="stylesheet" href="/css/informacion.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>

<body>

    <header class="cabecera"></header>
    <main class="login">

        <!-- CABECERA -->

        <div class="cabecera-login">
            <img class="vector" src="assets/img/LogoPawtnersFurever3.png" />

            <div class="nombre_aplicacion">
                <p>Pawtners</p>
                <p>Furever</p>
            </div>
        </div>


        <!-- LOGIN BOX -->

        <div class="login-box">

            <h2>Iniciar sesión</h2>

            <form method="POST" action="/login">

                <!-- NOMBRE DE USUARIO -->

                <label>Usuario</label>

                <input type="text" name="nombre_usuario" required>


                <!-- PASSWORD -->

                <label>Contraseña</label>

                <input type="password" name="contrasena" required>


                <!-- BOTON -->

                <button type="submit">
                    Login
                </button>

                <a class="btn-register" href="/animales">Entrar como invitado</a>

                <a class="btn-register" href="/usuarios/add">Registrarse</a>

                <a class="btn-register" href="/">Volver</a>

            </form>


            <!-- ERROR -->

            <?php include __DIR__ . '/componentes/informacion.php'; ?>

        </div>

    </main>

    <?php include __DIR__ . '/componentes/footer.php'; ?>

</body>

</html>