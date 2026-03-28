<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'MesVols') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>?v=<?= (int) filemtime(BASE_PATH . '/public/assets/css/styles.css') ?>">
</head>
<body class="<?= e($bodyClass ?? '') ?>">
    <div class="bg-orb bg-orb--one" aria-hidden="true"></div>
    <div class="bg-orb bg-orb--two" aria-hidden="true"></div>

    <?php require BASE_PATH . '/app/views/partials/navbar.php'; ?>

    <main class="page">
        <?= $content ?>
    </main>

    <script src="<?= base_url('assets/js/app.js') ?>" defer></script>
</body>
</html>
