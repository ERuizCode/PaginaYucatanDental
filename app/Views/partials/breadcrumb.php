<?php
/**
 * Migas de pan (Inicio › Página) para las páginas que no están en el menú principal.
 * Incluye los datos estructurados BreadcrumbList para buscadores (con las URLs públicas).
 *
 * @var string $path  Ruta de la página actual (ej. 'privacy-notice')
 * @var string $title Nombre de la página actual
 */
?>
<nav class="breadcrumb" aria-label="<?= esc(lang('Site.breadcrumb'), 'attr') ?>">
    <ol>
        <li><a href="<?= page_url() ?>"><?= esc(lang('Site.menu.home')) ?></a></li>
        <li aria-current="page"><?= esc($title) ?></li>
    </ol>
</nav>
<?= view('partials/breadcrumb-ld', ['path' => $path, 'title' => $title]) ?>
