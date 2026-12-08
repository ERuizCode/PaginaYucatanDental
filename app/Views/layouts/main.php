<?php
/**
 * Layout principal. Cada página define las secciones "content" y, opcionalmente, "title" y "description".
 *
 * @var CodeIgniter\View\View $this
 */
$clinic      = config('Clinic');
$title       = trim($this->renderSection('title'));
$description = trim($this->renderSection('description'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title !== '' ? esc($title) . ' - ' : '' ?><?= esc($clinic->name) ?></title>
    <meta name="description" content="<?= esc($description !== '' ? $description : 'Yucatan Dental: professional dental practice in the Centro Historico of Merida, Mexico. Attention in English.', 'attr') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@500;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
    <?= $this->include('partials/header') ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('partials/footer') ?>

    <script src="<?= base_url('assets/js/main.js') ?>" defer></script>
</body>
</html>
