<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pawtners Furever</title>

    <link rel="stylesheet" href="/css/fuentes.css">
    <link rel="stylesheet" href="/css/variables.css">
    <link rel="stylesheet" href="/css/layout.css">
    <link rel="stylesheet" href="/css/general.css">
    <link rel="stylesheet" href="/css/mensajes.css">
    <link rel="stylesheet" href="/css/landing.css">
</head>

<body>

    <!-- CABECERA -->

    <header class="cabecera-landing">

        <a href="/" class="logo-landing">
            <img src="/assets/img/LogoPawtnersFurever.png" alt="Logo de Pawtners Furever">

            <span>Pawtners Furever</span>
        </a>

        <div class="acciones-landing">
            <a href="/login" class="boton-login-landing">
                Iniciar sesión
            </a>

            <a href="/usuarios/add" class="boton-registro-landing">
                Registrarse
            </a>
        </div>

    </header>

    <main class="landing">

        <?php include __DIR__ . '/componentes/informacion.php'; ?>

        <!-- PRESENTACIÓN -->

        <section class="hero">

            <div class="hero-contenido">

                <span class="hero-etiqueta">
                    Adopta · Cuida · Comparte
                </span>

                <h1>
                    Encuentra a tu
                    <span>compañero para siempre</span>
                </h1>

                <p>
                    Hay miles de animales esperando una oportunidad.
                    Descubre compañeros que buscan un hogar y encuentra
                    esa conexión especial que cambiará vuestras vidas.
                </p>

                <div class="hero-acciones">

                    <a href="/login" class="hero-boton-principal">
                        Explorar animales
                    </a>

                    <a href="/usuarios/add" class="hero-boton-secundario">
                        Únete a Pawtners
                    </a>

                </div>

            </div>

            <div class="hero-decoracion">

                <div class="hero-circulo">

                    <img src="/assets/img/LogoPawtnersFurever4.png" alt="Pawtners Furever">

                </div>

                <div class="hero-mensaje">
                    <p>Un hogar, una nueva historia</p>
                </div>

            </div>

        </section>

        <!-- ANIMALES DESTACADOS -->

        <section class="animales-destacados">
            <div class="animales-destacados-contenido">
                <div class="animales-destacados-cabecera">
                    <span class="seccion-etiqueta">Nuestros animales</span>
                    <h2>Encuentra a tu nuevo compañero</h2>
                    <p>
                        Estos animales están esperando una oportunidad
                        para encontrar un hogar donde recibir cariño.
                    </p>
                </div>

                <?php if (!empty($data['animales'])): ?>
                    <div class="animales-destacados-grid">
                        <?php foreach ($data['animales'] as $animal): ?>
                            <article class="animal-destacado-card">
                                <img src="<?= !empty($animal->getFotografia())
                                    ? '/uploads/animales/' . htmlspecialchars($animal->getFotografia(), ENT_QUOTES, 'UTF-8')
                                    : '/assets/img/LogoPawtnersFurever2.png' ?>"
                                    onerror="this.onerror=null;this.src='/assets/img/LogoPawtnersFurever2.png'"
                                    alt="Fotografía de <?= htmlspecialchars($animal->getNombre(), ENT_QUOTES, 'UTF-8') ?>">

                                <div class="animal-destacado-info">
                                    <h3>
                                        <?= htmlspecialchars($animal->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                                    </h3>

                                    <strong>
                                        <p>
                                            <?= htmlspecialchars($animal->getEspecie(), ENT_QUOTES, 'UTF-8') ?>
                                            ·
                                            <?= $animal->getEdad() ?> años
                                        </p>
                                    </strong>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="animales-destacados-vacio">
                        Actualmente no hay animales disponibles para adopción.
                    </p>
                <?php endif; ?>

                <a href="/login" class="animales-destacados-boton">
                    Ver todos los animales
                </a>
            </div>
        </section>

        <!-- CÓMO FUNCIONA -->

        <section class="como-funciona">
            <div class="como-funciona-contenido">
                <div class="como-funciona-cabecera">
                    <span class="seccion-etiqueta">¿Cómo funciona?</span>
                    <h2>Adoptar nunca había sido tan sencillo</h2>
                    <p>
                        Te acompañamos durante el proceso para que encuentres
                        a tu compañero ideal y puedas darle un nuevo hogar.
                    </p>
                </div>

                <div class="como-funciona-pasos">
                    <article class="paso-adopcion">
                        <span class="paso-adopcion-numero">Paso 1</span>
                        <h3>Encuentra a tu compañero</h3>
                        <p>
                            Explora los animales disponibles y descubre
                            cuál de ellos encaja mejor contigo.
                        </p>
                    </article>

                    <article class="paso-adopcion">
                        <span class="paso-adopcion-numero">Paso 2</span>
                        <h3>Solicita la adopción de tu animal</h3>
                        <p>
                            Cuando encuentres a tu futuro compañero,
                            envía una solicitud de adopción al refugio.
                        </p>
                    </article>

                    <article class="paso-adopcion">
                        <span class="paso-adopcion-numero">Paso 3</span>
                        <h3>Empieza una nueva historia</h3>
                        <p>
                            El refugio revisará tu solicitud y, si todo
                            va bien, podréis comenzar vuestra vida juntos.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- PARA REFUGIOS -->

        <section class="para-refugios">
            <div class="para-refugios-contenido">
                <div class="para-refugios-texto">
                    <span class="seccion-etiqueta">Para refugios</span>

                    <h2>Ayúdanos a encontrar un hogar para cada animal</h2>

                    <p>
                        En Pawtners Furever queremos ayudar a los refugios
                        a dar visibilidad a sus animales y facilitar el
                        encuentro con personas que desean adoptar.
                    </p>

                    <div class="para-refugios-ventajas">
                        <div class="ventaja-refugio">
                            <div>
                                <h3>Mayor visibilidad</h3>
                                <p>
                                    Publica tus animales y permite que más
                                    personas conozcan sus historias.
                                </p>
                            </div>
                        </div>

                        <div class="ventaja-refugio">
                            <div>
                                <h3>Gestión de adopciones</h3>
                                <p>
                                    Administra las solicitudes de adopción
                                    desde una misma plataforma.
                                </p>
                            </div>
                        </div>

                        <div class="ventaja-refugio">
                            <div>
                                <h3>Más oportunidades</h3>
                                <p>
                                    Acerca a tus animales a personas que
                                    buscan un compañero para toda la vida.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="para-refugios-accion">
                        <a href="/usuarios/add" class="para-refugios-boton">
                            Registra tu refugio
                        </a>
                    </div>
                </div>

                <div class="para-refugios-imagen">
                    <img src="/assets/img/Refugio.png" alt="Ilustración de un refugio de animales">
                </div>
            </div>
        </section>

    </main>

    <?php include __DIR__ . '/componentes/footer.php'; ?>

</body>

</html>