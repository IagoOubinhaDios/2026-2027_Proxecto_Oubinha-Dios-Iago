<?php

// Recuperar mensajes flash.
$mensajeFlash = $_SESSION['flash_success'] ?? null;
$mensajeFlashError = $_SESSION['flash_error'] ?? null;

// Eliminar mensajes flash.
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

// Unificar mensajes de éxito y error.
$mensajeSuccess = $data['success'] ?? $mensajeFlash;
$errores = $data['errores'] ?? $data['errors'] ?? [];

if ($mensajeFlashError) {
    $errores[] = $mensajeFlashError;
}

?>

<div id="mensajes-pagina">

    <?php if (!empty($mensajeSuccess)): ?>

        <div class="success">
            <?= htmlspecialchars($mensajeSuccess, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php endif; ?>

    <?php if (!empty($errores)): ?>

        <?php foreach ($errores as $error): ?>

            <div class="errors">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>