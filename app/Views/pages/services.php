<?php
/**
 * @var CodeIgniter\View\View $this
 * @var list<array>           $services
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= lang('Pages.services.title') ?><?= $this->endSection() ?>
<?= $this->section('description') ?><?= lang('Pages.services.description') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero bg-services">
    <div class="container"><h1><?= esc(lang('Site.menu.services')) ?></h1></div>
</section>

<section class="section">
    <div class="container grid-2 grid-2--center">
        <div>
            <header class="section-title">
                <h2><?= esc(lang('Pages.services.offer')) ?></h2>
            </header>
            <p><?= esc(lang('Pages.services.offer1')) ?></p>
            <p><?= esc(lang('Pages.services.offer2')) ?></p>
        </div>
        <img class="rounded" src="<?= asset('assets/img/services-teeth.webp') ?>" alt="<?= esc(lang('Pages.services.imgAlt'), 'attr') ?>" width="1000" height="667" loading="lazy">
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <header class="section-title section-title--center">
            <h2><?= esc(lang('Pages.services.techTitle')) ?></h2>
        </header>
        <div class="tech-grid">
            <?php foreach (lang('Pages.services.tech') as [$file, $caption, $alt]): ?>
                <figure class="tech">
                    <img src="<?= asset('assets/img/' . $file . '-900.webp') ?>" srcset="<?= esc(asset('assets/img/' . $file . '-600.webp'), 'attr') ?> 600w, <?= esc(asset('assets/img/' . $file . '-900.webp'), 'attr') ?> 900w" sizes="(max-width: 600px) 100vw, (max-width: 1200px) 45vw, 540px" alt="<?= esc($alt, 'attr') ?>" width="900" height="675" loading="lazy" decoding="async">
                    <figcaption><?= esc($caption) ?></figcaption>
                </figure>
            <?php endforeach ?>
        </div>
    </div>
</section>

<section class="section section--soft">
    <div class="container">
        <header class="section-title section-title--center">
            <h2><?= esc(lang('Pages.services.list')) ?></h2>
            <p><?= esc(lang('Pages.services.listText')) ?></p>
        </header>

        <?php $icons = asset('assets/img/services.svg'); // ilustraciones propias (tools/service-icons.py) ?>
        <div class="services">
            <?php foreach ($services as $s): ?>
                <article class="service" id="<?= esc($s['slug'], 'attr') ?>">
                    <details class="service__details" open data-collapse-mobile>
                        <summary class="service__summary">
                            <svg class="service__icon" aria-hidden="true" focusable="false"><use href="<?= esc($icons, 'attr') ?>#<?= esc($s['slug'], 'attr') ?>"></use></svg>
                            <h3><?= esc($s['name']) ?></h3>
                        </summary>
                        <div class="service__body">
                            <?php if ($s['description'] !== ''): ?>
                                <p><?= esc($s['description']) ?></p>
                            <?php endif ?>
                            <dl class="service__meta">
                                <?php if ($s['cost'] !== ''): ?>
                                    <div><dt><?= esc(lang('Pages.services.cost')) ?></dt><dd><?= esc($s['cost']) ?></dd></div>
                                <?php endif ?>
                                <?php if ($s['duration'] !== ''): ?>
                                    <div><dt><?= esc(lang('Pages.services.duration')) ?></dt><dd><?= esc($s['duration']) ?></dd></div>
                                <?php endif ?>
                            </dl>
                            <?php if ($s['notes'] !== ''): ?>
                                <div class="service__note">
                                    <strong><?= esc(lang('Pages.services.note')) ?></strong>
                                    <?= nl2br(esc($s['notes'])) ?>
                                </div>
                            <?php endif ?>
                        </div>
                    </details>
                </article>
            <?php endforeach ?>
        </div>
        <p class="section-title--center"><?= lang('Pages.services.cross', [
            '<a href="' . page_url('faq-page') . '">' . esc(lang('Pages.services.crossFaq')) . '</a>',
            '<a href="' . page_url('dental-tourist') . '">' . esc(lang('Pages.services.crossTourist')) . '</a>',
        ]) ?></p>
    </div>
</section>

<?= $this->include('partials/cta') ?>

<?= $this->endSection() ?>
