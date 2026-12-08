<?php
/**
 * @var CodeIgniter\View\View $this
 * @var list<array>           $services
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Our Services<?= $this->endSection() ?>
<?= $this->section('description') ?>Dental services and approximate prices at Yucatan Dental in Merida: crowns, veneers, implants, root canals, cleaning and more.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero" style="background-image: url('<?= base_url('assets/img/services-self.jpg') ?>')">
    <div class="container"><h1>Our Services</h1></div>
</section>

<section class="section">
    <div class="container grid-2 grid-2--center">
        <div>
            <header class="section-title">
                <h2>What we offer</h2>
            </header>
            <p>Yucatan Dental provides a host of dental services, including Aesthetic and Prosthetic dentistry, Implantology, Orthodontics and integrated dental disciplines with a high standard of care and the assistance of qualified specialists.</p>
            <p>We use dental software to track our patient records, and digital X-Ray technology. We use technology from Nobel Biocare and Ivoclar Vivodent for prostheses. For dental implants, we use products from Nobel Biocare, 3i and Straumann.</p>
        </div>
        <img class="rounded" src="<?= base_url('assets/img/services-teeth.jpg') ?>" alt="Dental treatment" loading="lazy">
    </div>
</section>

<section class="section section--soft">
    <div class="container">
        <header class="section-title section-title--center">
            <h2>Services</h2>
            <p>The following are a list of some of the services that we provide and approximate prices for those services. Some prices obviously are dependent upon the situation and the patient. Prices are MX Pesos.</p>
        </header>

        <div class="services">
            <?php foreach ($services as $s): ?>
                <article class="service" id="<?= esc($s['slug'], 'attr') ?>">
                    <h3><?= esc($s['name']) ?></h3>
                    <?php if ($s['description'] !== ''): ?>
                        <p><?= esc($s['description']) ?></p>
                    <?php endif ?>
                    <dl class="service__meta">
                        <?php if ($s['cost'] !== ''): ?>
                            <div><dt>Cost</dt><dd><?= esc($s['cost']) ?></dd></div>
                        <?php endif ?>
                        <?php if ($s['duration'] !== ''): ?>
                            <div><dt>Typical duration</dt><dd><?= esc($s['duration']) ?></dd></div>
                        <?php endif ?>
                    </dl>
                    <?php if ($s['notes'] !== ''): ?>
                        <div class="service__note">
                            <strong>Note:</strong>
                            <?= nl2br(esc($s['notes'])) ?>
                        </div>
                    <?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</section>

<?= $this->include('partials/cta') ?>

<?= $this->endSection() ?>
