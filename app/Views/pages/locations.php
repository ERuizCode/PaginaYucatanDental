<?php
/**
 * @var CodeIgniter\View\View $this
 */
$clinic = config('Clinic');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Our Locations<?= $this->endSection() ?>
<?= $this->section('description') ?>Yucatan Dental is in downtown Merida, one block east of the Merida English Library and five blocks from the Plaza Grande.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="map">
    <iframe src="<?= esc($clinic->mapEmbed, 'attr') ?>" title="Map: <?= esc($clinic->address, 'attr') ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>

<section class="section">
    <div class="container grid-2 grid-2--center">
        <div class="gallery">
            <img class="rounded" src="<?= base_url('assets/img/our-location.jpg') ?>" alt="Yucatan Dental reception" loading="lazy">
            <img class="rounded" src="<?= base_url('assets/img/fachada.jpg') ?>" alt="Front of the Yucatan Dental office" loading="lazy">
        </div>
        <div>
            <header class="section-title">
                <h2>Our location:</h2>
                <p>We are located one block east of the Merida English Library and just five blocks from the Plaza Grande in the center of downtown Merida. Parking is across the street in the lot, or on the street.</p>
            </header>
            <h3 class="h5">Downtown Mérida</h3>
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
                    <?= esc($clinic->address) ?>
                </li>
            </ul>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
