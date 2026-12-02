<header class="cabecera">

    <div class="branding" onclick="window.location.href='/animales'">

        <img
            class="logo"
            src="/view/img/LogoPawtnersFurever.png"
            alt="Logo PawtnersFurever">

        <div class="titulo-app">
            PawtnersFurever
        </div>

    </div>

    <div class="menu-usuario">

        <button
            type="button"
            class="boton-usuario"
            id="botonUsuario">

            <img
                class="icono-usuario"
                src="<?= !empty($_SESSION['usuario']['fotografia'])
                    ? '/uploads/' . $_SESSION['usuario']['fotografia']
                    : '/view/img/UsuarioGenerico.png' ?>"
                alt="Usuario">

        </button>

        <div
            class="dropdown-usuario"
            id="dropdownUsuario">

            <div class="usuario-info">

                <strong>
                    <?= htmlspecialchars(
                        $_SESSION['usuario']['nombre_usuario']
                        ?? 'Invitado'
                    ) ?>
                </strong>

                <span>
                    <?= htmlspecialchars(
                        $_SESSION['usuario']['email']
                        ?? ''
                    ) ?>
                </span>

            </div>

            <?php if (isset($_SESSION['usuario'])): ?>

                <a href="/usuarios/<?= $_SESSION['usuario']['id'] ?>">
                    Perfil
                </a>

                <?php if ($_SESSION['usuario']['tipo'] == 3): ?>

                    <a href="/animales?id_refugio=<?= $_SESSION['usuario']['id_refugio'] ?>">
                        Animales
                    </a>

                <?php else: ?>

                    <a href="/animales">
                        Animales
                    </a>

                <?php endif; ?>

                <a href="/refugios">
                    Refugios
                </a>

                <?php if ($_SESSION['usuario']['tipo'] != 2): ?>

                    <a href="<?= $_SESSION['usuario']['id_refugio']
                        ? '/refugios/' . $_SESSION['usuario']['id_refugio'] . '/adopciones'
                        : '/adopciones' ?>">
                        Adopciones
                    </a>

                    <a href="/enfermedades">
                        Enfermedades
                    </a>

                <?php endif; ?>

                <?php if ($_SESSION['usuario']['tipo'] != 3): ?>

                    <a href="/usuarios/<?= $_SESSION['usuario']['id'] ?>/favoritos">
                        Favoritos
                    </a>

                <?php endif; ?>

                <a href="/mensajes/<?= $_SESSION['usuario']['id'] ?>">
                    Mensajes
                </a>

                <?php if ($_SESSION['usuario']['tipo'] == 1): ?>

                    <a href="/usuarios">
                        Usuarios
                    </a>

                <?php endif; ?>

                <form
                    method="POST"
                    action="/logout"
                    class="form-logout">

                    <button
                        type="submit"
                        class="cerrar-sesion">
                        Cerrar sesión
                    </button>

                </form>

            <?php endif; ?>

        </div>

    </div>

</header>

<script>

    const botonUsuario = document.getElementById('botonUsuario');
    const dropdownUsuario = document.getElementById('dropdownUsuario');

    botonUsuario.addEventListener('click', function (e) {

        e.stopPropagation();

        dropdownUsuario.classList.toggle('activo');

    });

    document.addEventListener('click', function () {

        dropdownUsuario.classList.remove('activo');

    });

</script>