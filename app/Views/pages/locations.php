<?php
/**
 * @var CodeIgniter\View\View $this
 */
$clinic  = config('Clinic');
$address = $clinic->street . ', ' . $clinic->postalCode . ' ' . $clinic->city . ', ' . $clinic->region;
// Ruta en Google Maps hasta el consultorio (en el celular abre la app de Maps).
$directions = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($clinic->name . ', ' . $address);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= lang('Pages.locations.title') ?><?= $this->endSection() ?>
<?= $this->section('description') ?><?= lang('Pages.locations.description') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- El mapa de Google solo se carga si la persona lo pide (main.js); antes no se conecta nada con Google.
     Sin JavaScript, el botón abre la ficha del consultorio en Google Maps. -->
<section class="map" data-map aria-label="<?= esc(lang('Pages.locations.map'), 'attr') ?>">
    <img class="map__preview" src="<?= asset('assets/img/location-yucatan-dental.webp') ?>" alt="" width="560" height="330">
    <div class="map__overlay">
        <a class="btn" href="<?= esc($clinic->googleReviewsUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer" data-map-embed="<?= esc($clinic->mapEmbed, 'attr') ?>" data-map-title="<?= esc(lang('Pages.locations.map') . ': ' . $address, 'attr') ?>"><?= esc(lang('Pages.locations.showMap')) ?></a>
        <p class="map__note"><?= esc(lang('Pages.locations.mapNote')) ?></p>
    </div>
</section>

<section class="section">
    <div class="container grid-2 grid-2--center">
        <?php $photos = lang('Pages.locations.photos'); ?>
        <!-- Galería sin avance automático: la persona decide cuándo cambiar de foto. -->
        <div class="slider slider--gallery" data-slider>
            <button class="slider__btn slider__btn--prev" type="button" data-slider-prev aria-label="<?= esc(lang('Pages.locations.prev'), 'attr') ?>">‹</button>
            <div class="slider__track" data-slider-track tabindex="0" role="region" aria-label="<?= esc(lang('Pages.locations.gallery'), 'attr') ?>">
                <?php foreach ($photos as $i => [$file, $width, $height, $caption, $alt]): ?>
                    <figure class="photo">
                        <img src="<?= asset('assets/img/' . $file) ?>" alt="<?= esc($alt, 'attr') ?>" width="<?= $width ?>" height="<?= $height ?>"<?= $i > 0 ? ' loading="lazy"' : '' ?>>
                        <figcaption><span class="photo__count"><?= esc(lang('Pages.locations.photoOf', [$i + 1, count($photos)])) ?></span><?= esc($caption) ?></figcaption>
                    </figure>
                <?php endforeach ?>
            </div>
            <button class="slider__btn slider__btn--next" type="button" data-slider-next aria-label="<?= esc(lang('Pages.locations.next'), 'attr') ?>">›</button>
        </div>
        <div>
            <header class="section-title">
                <span class="eyebrow"><?= esc(lang('Site.menu.locations')) ?></span>
                <h1 class="h2"><?= esc(lang('Pages.locations.heading')) ?></h1>
                <p><?= esc(lang('Pages.locations.text')) ?></p>
            </header>
            <h3 class="h5"><?= esc(lang('Pages.locations.downtown')) ?></h3>
            <ul class="contact-list contact-list--icons">
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
                    <a href="tel:<?= esc($clinic->phoneLink, 'attr') ?>"><?= esc($clinic->phone) ?></a>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <a href="mailto:<?= esc($clinic->email, 'attr') ?>"><?= esc($clinic->email) ?></a>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    <?= esc($address) ?>
                </li>
            </ul>

            <div class="btn-row">
                <a class="btn" href="<?= esc($directions, 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc(lang('Pages.locations.directions')) ?></a>
                <a class="btn btn--wa" href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= view('partials/icon-whatsapp') ?><?= esc(lang('Site.cta.whatsapp')) ?></a>
                <a class="btn btn--outline" href="<?= esc($clinic->googleReviewsUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc(lang('Pages.locations.openMaps')) ?></a>
            </div>

            <h3 class="h5"><?= esc(lang('Site.footer.hours')) ?></h3>
            <?= view('partials/hours', ['class' => 'hours--light']) ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
