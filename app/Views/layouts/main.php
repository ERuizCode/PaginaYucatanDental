<?php
/**
 * Layout principal. Cada página define "content" y, opcionalmente:
 *  - "title":       título de la página (se agrega " - Yucatan Dental", igual que el sitio original)
 *  - "description": meta descripción
 *  - "head":        etiquetas extra en <head> (ej. datos estructurados de la página)
 *  - "robots":      "noindex" para páginas que no deben aparecer en buscadores (404)
 *
 * @var CodeIgniter\View\View $this
 */
$clinic      = config('Clinic');
$locale      = current_locale();
$title       = trim($this->renderSection('title'));
$description = trim($this->renderSection('description'));
$head        = $this->renderSection('head');
$noindex     = trim($this->renderSection('robots')) === 'noindex';

$fullTitle = ($title !== '' ? $title . ' - ' : '') . $clinic->name;
$canonical = canonical_url();
$ogImage   = $clinic->siteUrl . 'assets/img/og-image.jpg';

// Datos estructurados del consultorio (schema.org/Dentist): ayudan a Google a mostrar
// dirección, teléfono y horario en los resultados y en Maps.
$openingHours = [];
foreach ($clinic->hours as $day => $time) {
    if ($time !== null) {
        $openingHours[] = [
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => 'https://schema.org/' . $day,
            'opens'     => $time[0],
            'closes'    => $time[1],
        ];
    }
}
$dentist = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Dentist',
    '@id'         => $clinic->siteUrl . '#dentist',
    'name'        => $clinic->name,
    'url'         => $clinic->siteUrl,
    'logo'        => $clinic->siteUrl . 'assets/img/logo.png',
    'image'       => $ogImage,
    'telephone'   => $clinic->phone,
    'email'       => $clinic->email,
    'priceRange'  => '$$',
    'currenciesAccepted' => 'MXN, USD, EUR',
    'paymentAccepted'    => 'Cash, Credit Card',
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => $clinic->street,
        'addressLocality' => $clinic->city,
        'addressRegion'   => $clinic->region,
        'postalCode'      => $clinic->postalCode,
        'addressCountry'  => $clinic->country,
    ],
    'openingHoursSpecification' => $openingHours,
    'hasMap'                    => $clinic->googleReviewsUrl,
    'availableLanguage'         => ['English', 'Spanish'],
    'sameAs'                    => [$clinic->facebook, $clinic->videoUrl],
];
?>
<!DOCTYPE html>
<html lang="<?= $locale === 'es' ? 'es-MX' : 'en-US' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($fullTitle) ?></title>
    <?php if ($description !== ''): ?>
    <meta name="description" content="<?= esc($description) ?>">
    <?php endif ?>
    <meta name="robots" content="<?= $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' ?>">
    <?php if (! $noindex): ?>
    <link rel="canonical" href="<?= esc($canonical) ?>">
    <?php endif ?>

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= esc($clinic->name) ?>">
    <meta property="og:title" content="<?= esc($fullTitle) ?>">
    <?php if ($description !== ''): ?>
    <meta property="og:description" content="<?= esc($description) ?>">
    <?php endif ?>
    <meta property="og:url" content="<?= esc($canonical) ?>">
    <meta property="og:image" content="<?= esc($ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <?php foreach ($clinic->languages as $code => [$short, $ogLocale]): ?>
    <meta property="<?= $code === $locale ? 'og:locale' : 'og:locale:alternate' ?>" content="<?= $ogLocale ?>">
    <?php endforeach ?>
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="<?= base_url('favicon.ico') ?>" sizes="48x48">
    <link rel="icon" href="<?= base_url('favicon.svg') ?>" type="image/svg+xml">
    <link rel="apple-touch-icon" href="<?= base_url('apple-touch-icon.png') ?>">
    <meta name="theme-color" content="#1e2d78">

    <link rel="preload" href="<?= base_url('assets/fonts/opensans-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= base_url('assets/fonts/catamaran-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    <script src="<?= asset('assets/js/a11y-init.js') ?>"></script>

    <script type="application/ld+json"><?= json_ld($dentist) ?></script>
    <?= $head ?>
</head>
<body data-new-tab="<?= esc(lang('Site.newTab'), 'attr') ?>">
    <a class="skip-link" href="#content"><?= lang('Site.skip') ?></a>

    <?php /* Accesibilidad al inicio del orden del teclado (se ve fija abajo a la derecha). */ ?>
    <?= $this->include('partials/a11y') ?>

    <?= $this->include('partials/header') ?>

    <main id="content" tabindex="-1">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('partials/footer') ?>

    <a class="wa-float" href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc(lang('Site.cta.whatsapp'), 'attr') ?>" title="<?= esc(lang('Site.cta.whatsapp'), 'attr') ?>">
        <?= view('partials/icon-whatsapp') ?>
    </a>

    <script src="<?= asset('assets/js/main.js') ?>" defer></script>
</body>
</html>
