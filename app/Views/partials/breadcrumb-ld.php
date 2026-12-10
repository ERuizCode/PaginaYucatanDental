<?php
/**
 * Datos estructurados BreadcrumbList (Inicio > Página) sin migas visibles.
 *
 * @var string $path  Ruta de la página actual (ej. 'our-services')
 * @var string $title Nombre de la página actual
 */
$crumbs = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => lang('Site.menu.home'), 'item' => canonical_url('')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $title, 'item' => canonical_url($path)],
    ],
];
?>
<script type="application/ld+json"><?= json_ld($crumbs) ?></script>
