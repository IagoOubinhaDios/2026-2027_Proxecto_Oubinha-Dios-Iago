<?php if (!empty($data['success'])): ?>

    <div class="success">

        <?= $data['success'] ?>

    </div>

<?php endif; ?>

<?php if (!empty($data['errores'])): ?>

    <?php foreach ($data['errores'] as $error): ?>

        <div class="errors">

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endforeach; ?>

<?php endif; ?>