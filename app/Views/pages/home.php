<?php
/**
 * @var CodeIgniter\View\View $this
 * @var list<array>           $testimonials
 */
$clinic = config('Clinic');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= lang('Pages.home.title') ?><?= $this->endSection() ?>
<?= $this->section('description') ?><?= lang('Pages.home.description') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="hero">
    <div class="container hero__inner">
        <div class="hero__text">
            <span class="eyebrow"><?= esc(lang('Pages.home.heroEyebrow')) ?></span>
            <h1><?= esc(lang('Pages.home.h1')) ?></h1>
            <p class="hero__lead"><?= esc(lang('Pages.home.heroLead')) ?></p>
            <div class="hero__actions">
                <a class="btn" href="<?= page_url('contact-us') ?>"><?= esc(lang('Site.cta.book')) ?></a>
                <a class="btn btn--outline" href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer">
                    <?= view('partials/icon-whatsapp') ?>WhatsApp
                </a>
            </div>
            <p class="hero__call">
                <?= esc(lang('Pages.home.heroCall')) ?>
                <a href="tel:<?= esc($clinic->phoneLink, 'attr') ?>"><?= esc($clinic->phone) ?></a>
            </p>
        </div>
        <div class="hero__media">
            <img src="<?= asset('assets/img/equipo.webp') ?>" srcset="<?= asset('assets/img/equipo-600.webp') ?> 600w, <?= asset('assets/img/equipo-900.webp') ?> 900w, <?= asset('assets/img/equipo.webp') ?> 1400w" sizes="(max-width: 900px) 100vw, 560px" alt="<?= esc(lang('Pages.home.teamAlt'), 'attr') ?>" width="1400" height="803" fetchpriority="high">
        </div>
    </div>
</section>

<section class="trust">
    <div class="container trust__grid">
        <?php
        // Íconos de línea propios (sin librerías externas).
        $icons = [
            't1' => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 7 5-3 5 3-1.5-7"/>',
            't2' => '<path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6z"/><path d="m9 12 2 2 4-4"/>',
            't3' => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9h8M8 12h5"/>',
            't4' => '<path d="m12 3 2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.6 6.6 19.5l1.2-6-4.5-4.2 6.1-.7z"/>',
        ];
        ?>
        <?php foreach ($icons as $key => $path): ?>
            <div class="trust__item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><?= $path ?></svg>
                <div>
                    <h2 class="h5"><?= esc(lang('Pages.home.' . $key . 'Title')) ?></h2>
                    <p><?= esc(lang('Pages.home.' . $key . 'Text')) ?></p>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="section">
    <div class="container grid-2 intro">
        <article>
            <img class="rounded" src="<?= asset('assets/img/sonrisa.webp') ?>" alt="<?= esc(lang('Pages.home.heroAlt'), 'attr') ?>" width="1200" height="900" loading="lazy">
            <p><?= lang('Pages.home.intro1') /* contiene <strong> propio */ ?></p>
        </article>
        <article>
            <img class="rounded" src="<?= asset('assets/img/consultorio-yucatan-dental1.webp') ?>" alt="<?= esc(lang('Pages.home.intro2Alt'), 'attr') ?>" width="800" height="493" loading="lazy">
            <p><?= esc(lang('Pages.home.intro2')) ?></p>
        </article>
    </div>
</section>

<section class="dedicated">
    <div class="dedicated__text">
        <h2><?= esc(lang('Pages.home.dedicated')) ?></h2>
        <p><?= esc(lang('Pages.home.dedicatedText')) ?></p>
        <img class="signature" src="<?= asset('assets/img/firma.webp') ?>" alt="" width="320" height="95" loading="lazy">
        <p class="signature__name">Jesús Manuel Sánchez Ruz</p>
    </div>
    <div class="dedicated__media bg-dedicated">
        <!-- Sin JavaScript el enlace lleva a YouTube; con JavaScript el video se reproduce aquí al presionarlo. -->
        <a class="play" href="<?= esc($clinic->videoUrl, 'attr') ?>" data-video="<?= esc($clinic->videoEmbed, 'attr') ?>" data-video-title="<?= esc(lang('Pages.home.videoTitle'), 'attr') ?>" aria-label="<?= esc(lang('Pages.home.video'), 'attr') ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
        </a>
    </div>
</section>

<section class="section">
    <div class="container">
        <header class="section-title section-title--center">
            <span class="eyebrow"><?= esc(lang('Pages.home.eyebrow')) ?></span>
            <h2><?= esc(lang('Pages.home.say')) ?></h2>
            <p><?= esc(lang('Pages.home.sayText')) ?></p>
        </header>
        <?= $this->include('partials/testimonials') ?>
    </div>
</section>

<section class="section section--soft">
    <div class="container results">
        <header class="section-title section-title--center">
            <h2><?= esc(lang('Pages.home.resultsTitle')) ?></h2>
            <p><?= esc(lang('Pages.home.resultsText')) ?></p>
        </header>
        <?php $results = lang('Pages.home.results'); ?>
        <!-- Misma galería que Ubicación, con avance automático cada 5 s y botón de pausa (WCAG 2.2.2). -->
        <div class="slider slider--gallery" data-slider data-slider-interval="5000">
            <button class="slider__btn slider__btn--prev" type="button" data-slider-prev aria-label="<?= esc(lang('Pages.home.resultsPrev'), 'attr') ?>">‹</button>
            <div class="slider__track" data-slider-track tabindex="0" role="region" aria-label="<?= esc(lang('Pages.home.resultsGallery'), 'attr') ?>">
                <?php foreach ($results as $i => [$file, $width, $height, $caption, $alt]): ?>
                    <?php $small = asset('assets/img/' . $file . '-800.webp'); $large = asset('assets/img/' . $file . '-1200.webp'); ?>
                    <figure class="photo photo--result">
                        <div class="photo__media">
                            <img src="<?= esc($large, 'attr') ?>" srcset="<?= esc($small, 'attr') ?> 800w, <?= esc($large, 'attr') ?> 1200w" sizes="(max-width: 1000px) 100vw, 960px" alt="<?= esc($alt, 'attr') ?>" width="<?= $width ?>" height="<?= $height ?>" loading="lazy" decoding="async">
                            <span class="photo__tag photo__tag--before" aria-hidden="true"><?= esc(lang('Pages.home.before')) ?></span>
                            <span class="photo__tag photo__tag--after" aria-hidden="true"><?= esc(lang('Pages.home.after')) ?></span>
                        </div>
                        <figcaption><span class="photo__count"><?= esc(lang('Pages.home.resultsOf', [$i + 1, count($results)])) ?></span><?= esc($caption) ?></figcaption>
                    </figure>
                <?php endforeach ?>
            </div>
            <button class="slider__btn slider__btn--next" type="button" data-slider-next aria-label="<?= esc(lang('Pages.home.resultsNext'), 'attr') ?>">›</button>
            <button class="slider__pause" type="button" data-slider-pause hidden aria-pressed="false" data-label-pause="<?= esc(lang('Site.testimonials.pause'), 'attr') ?>" data-label-play="<?= esc(lang('Site.testimonials.play'), 'attr') ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true" data-icon-pause><path d="M8 5h3v14H8zM13 5h3v14h-3z"/></svg>
                <svg viewBox="0 0 24 24" aria-hidden="true" data-icon-play hidden><path d="M8 5v14l11-7z"/></svg>
                <span><?= esc(lang('Site.testimonials.pause')) ?></span>
            </button>
        </div>
        <p class="results__note"><?= esc(lang('Pages.home.resultsNote')) ?></p>
    </div>
</section>

<?= $this->include('partials/cta') ?>

<section class="ask ask--simple">
    <div class="ask__text">
        <h2 class="h3"><?= esc(lang('Pages.home.ask')) ?></h2>
        <a href="mailto:<?= esc($clinic->contactEmail, 'attr') ?>"><?= esc($clinic->contactEmail) ?></a>
    </div>
</section>

<?= $this->endSection() ?>
