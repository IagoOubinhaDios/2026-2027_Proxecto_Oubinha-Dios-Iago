<?php
use model\FavoritoModel;

$animal = $data['animal'] ?? null;
$refugios = $data['refugios'] ?? [];
$estados = $data['estados'] ?? [];
$enfermedades = $data['enfermedades'] ?? [];
$enfermedades_animal = $data['enfermedades_animal'] ?? [];

$usuarioLogueado = isset($_SESSION['usuario']);

$id_usuario = $usuarioLogueado
    ? $_SESSION['usuario']['id']
    : null;

$esFavorito = false;

if ($usuarioLogueado) {
    $esFavorito = FavoritoModel::existe(
        $id_usuario,
        $animal->getIdAnimal()
    );
}

$permisoModificar = true;

if ($usuarioLogueado) {

    $permisoModificar =
        $_SESSION['usuario']['tipo'] == 2 ||
        (
            $_SESSION['usuario']['tipo'] == 3 &&
            $_SESSION['usuario']['id_refugio'] !== $animal->getIdRefugio()
        );
}

$permisoModificar = true;

if ($usuarioLogueado) {

    $permisoModificar =
        $_SESSION['usuario']['tipo'] == 2 ||
        (
            $_SESSION['usuario']['tipo'] == 3 &&
            $_SESSION['usuario']['id_refugio'] !== $animal->getIdRefugio()
        );
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Animal</title>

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

    <main class="animal">

        <!-- IMAGEN -->

        <img class="imagen-animal" src="/uploads/<?= $animal->getFotografia() ?>"
            onerror="this.src='/view/img/LogoPawtnersFurever2.png'">

        <form class="formulario" method="POST" action="/animales/<?= $animal->getIdAnimal() ?>"
            enctype="multipart/form-data">

            <input type="hidden" name="_method" value="PUT">

            <!-- NOMBRE -->

            <div class="titulo">

                <input type="text" name="nombre" value="<?= $animal->getNombre() ?>" class="input-titulo"
                    <?= $permisoModificar ? 'disabled' : '' ?>>

            </div>

            <?php include "view/componentes/informacion.php"; ?>

            <!-- ESPECIE Y RAZA -->

            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Especie
                    </label>

                    <input type="text" name="especie" value="<?= $animal->getEspecie() ?>" class="input-animal"
                        <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Raza
                    </label>

                    <input type="text" name="raza" value="<?= $animal->getRaza() ?>" class="input-animal"
                        <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

            </div>

            <!-- SEXO Y EDAD -->

            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Sexo
                    </label>

                    <?php $sexo = strtolower($animal->getSexo()); ?>

                    <select name="sexo" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>
                        <option value="Macho" <?= $sexo === 'macho' ? 'selected' : '' ?>>
                            Macho
                        </option>
                        <option value="Hembra" <?= $sexo === 'hembra' ? 'selected' : '' ?>>
                            Hembra
                        </option>
                    </select>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Edad
                    </label>

                    <input type="number" min="0" name="edad" value="<?= $animal->getEdad() ?>" class="input-animal"
                        <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

            </div>

            <!-- PESO Y TAMAÑO -->

            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Peso (en kg)
                    </label>

                    <input type="number" step="0.01" min="0" name="peso" value="<?= $animal->getPeso() ?>"
                        class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Tamaño (en cm)
                    </label>

                    <input type="number" step="0.01" min="0" name="tamano" value="<?= $animal->getTamano() ?>"
                        class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

            </div>

            <!-- ESTADO -->

            <div class="grupo-animal">

                <label class="label-animal">
                    Estado
                </label>

                <select name="id_estado" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                    <?php foreach ($estados as $estado): ?>

                        <option value="<?= $estado->getIdEstado() ?>" <?= $estado->getIdEstado() == $animal->getIdEstado() ? 'selected' : '' ?>>
                            <?= $estado->getNombre() ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- ENFERMEDADES -->

            <div class="grupo-animal">

                <label class="label-animal">
                    Enfermedades
                </label>

                <div class="lista-enfermedades">

                    <?php if (!empty($enfermedades_animal)): ?>

                        <?php foreach ($enfermedades_animal as $enfermedadAnimal): ?>

                            <?php foreach ($enfermedades as $enfermedad): ?>

                                <?php if (
                                    $enfermedadAnimal->getIdEnfermedad()
                                    == $enfermedad->getIdEnfermedad()
                                ): ?>

                                    <div class="enfermedad-item">

                                        <?= $enfermedad->getNombre() ?>

                                    </div>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="enfermedad-item">

                            Sin enfermedades

                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <!-- FOTOGRAFIA -->

            <div class="grupo-animal">

                <label class="label-animal">
                    Fotografía
                </label>

                <input type="file" name="fotografia" accept="image/*" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

            </div>

            <!-- REFUGIO -->

            <div class="grupo-animal">

                <label class="label-animal">
                    Refugio
                </label>

                <select name="id_refugio" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                    <?php foreach ($refugios as $refugio): ?>

                        <option value="<?= $refugio->getIdRefugio() ?>" <?= $refugio->getIdRefugio() == $animal->getIdRefugio() ? 'selected' : '' ?>>
                            <?= $refugio->getNombre() ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- DESCRIPCION -->

            <div class="titulo-descripcion">
                Descripción
            </div>

            <div class="grupo-descripcion">

                <textarea name="descripcion" class="textarea-animal" <?= $permisoModificar ? 'disabled' : '' ?>><?= $animal->getDescripcion() ?></textarea>

            </div>

            <?php if (!$permisoModificar): ?>

                <div class="contenedor-boton">

                    <button type="submit" class="boton-animal">
                        Modificar
                    </button>

                </div>

            <?php endif; ?>

        </form>

        <!-- BOTÓN COMENTARIOS -->


        <?php if ($usuarioLogueado): ?>

            <a class="boton-secundario" href="/animales/<?= $animal->getIdAnimal() ?>/comentarios">
                Ver comentarios
            </a>

            <!-- BOTÓN ADOPTAR -->

            <?php if ($_SESSION['usuario']['tipo'] !== 3 && $animal->getIdEstado() === 1): ?>

                <a class="boton-secundario" href="/adopciones/create/<?= $animal->getIdAnimal() ?>">
                    Adoptar
                </a>

            <?php endif; ?>

            <!-- VER ADOPCIONES -->

            <?php if ($_SESSION['usuario']['tipo'] == 1 || ($_SESSION['usuario']['tipo'] == 3 && $_SESSION['usuario']['id_refugio'] == $animal->getIdRefugio())): ?>
                <a class="boton-secundario" href="/animales/<?= $animal->getIdAnimal() ?>/adopciones">
                    Ver solicitudes de adopcion

                </a>

                <a class="boton-secundario" href="/animales/<?= $animal->getIdAnimal() ?>/enfermedades">
                    Ver enfermedades
                </a>
            <?php endif; ?>

            <!-- FAVORITOS -->

            <?php if ($_SESSION['usuario']['tipo'] !== 3): ?>

                <?php if (!$esFavorito): ?>

                    <form method="POST" action="/animales/<?= $animal->getIdAnimal() ?>/favorito">

                        <button type="submit" class="boton-secundario">
                            Añadir a favoritos
                        </button>

                    </form>

                <?php else: ?>

                    <form method="POST" action="/animales/<?= $animal->getIdAnimal() ?>/favorito">

                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit" class="boton-secundario">
                            Quitar de favoritos
                        </button>

                    </form>

                <?php endif; ?>

            <?php endif; ?>

        <?php endif; ?>

        <!-- VOLVER -->

        <a class="boton-secundario" href="/animales">
            Volver
        </a>

        <?php if ($_SESSION['usuario']['tipo'] == 1): ?>
            <form method="POST" action="/animales/<?= $animal->getIdAnimal() ?>">

                <input type="hidden" name="_method" value="DELETE">

                <button type="submit" class="boton-secundario">
                    Borrar animal
                </button>

            </form>
        <?php endif; ?>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>