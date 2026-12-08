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

<h1 class="sr-only"><?= esc(lang('Pages.home.h1')) ?></h1>

<section class="section">
    <div class="container grid-2 intro">
        <article>
            <img class="rounded" src="<?= base_url('assets/img/sonrisa.webp') ?>" alt="<?= esc(lang('Pages.home.heroAlt'), 'attr') ?>" width="1200" height="900" fetchpriority="high">
            <p><?= lang('Pages.home.intro1') /* contiene <strong> propio */ ?></p>
        </article>
        <article>
            <img class="rounded" src="<?= base_url('assets/img/consultorio-yucatan-dental1.webp') ?>" alt="<?= esc(lang('Pages.home.intro2Alt'), 'attr') ?>" width="800" height="493">
            <p><?= esc(lang('Pages.home.intro2')) ?></p>
        </article>
    </div>
</section>

<section class="section section--tight">
    <div class="container features">
        <?php foreach ([['icon-higiene', 97, 92, 'f1'], ['icon-estandar', 97, 94, 'f2'], ['icon-ingles', 97, 85, 'f3']] as [$icon, $w, $h, $key]): ?>
            <div class="feature">
                <img src="<?= base_url('assets/img/' . $icon . '.webp') ?>" alt="" width="<?= $w ?>" height="<?= $h ?>" loading="lazy">
                <div>
                    <h2 class="h5"><?= esc(lang('Pages.home.' . $key . 'Title')) ?></h2>
                    <p><?= esc(lang('Pages.home.' . $key . 'Text')) ?></p>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="dedicated">
    <div class="dedicated__text">
        <h2><?= esc(lang('Pages.home.dedicated')) ?></h2>
        <p><?= esc(lang('Pages.home.dedicatedText')) ?></p>
        <img class="signature" src="<?= base_url('assets/img/firma.webp') ?>" alt="" width="320" height="95" loading="lazy">
        <p class="signature__name">Jesús Manuel Sánchez Ruz</p>
    </div>
    <div class="dedicated__media bg-dedicated">
        <a class="play" href="<?= esc($clinic->videoUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc(lang('Pages.home.video'), 'attr') ?>">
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

<?= $this->include('partials/cta') ?>

<section class="ask">
    <div class="ask__media bg-ask" role="img" aria-label="<?= esc(lang('Pages.home.teamAlt'), 'attr') ?>"></div>
    <div class="ask__text">
        <h2 class="h3"><?= esc(lang('Pages.home.ask')) ?></h2>
        <a href="mailto:<?= esc($clinic->contactEmail, 'attr') ?>"><?= esc($clinic->contactEmail) ?></a>
    </div>
</section>

<?= $this->endSection() ?>
