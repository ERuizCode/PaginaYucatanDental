<?php
/**
 * @var CodeIgniter\View\View $this
 * @var list<array>           $team
 * @var list<array>           $testimonials
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>About Us<?= $this->endSection() ?>
<?= $this->section('description') ?>Meet the dentists of Yucatan Dental: Dr. Jesús Sánchez, Dra. Claudia Flota and Dra. Mar Cabrera.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero page-hero--plain">
    <div class="container"><h1>About Us</h1></div>
</section>

<?php foreach ($team as $i => $member): ?>
    <section class="section<?= $i % 2 ? ' section--soft' : '' ?>">
        <div class="container grid-2 grid-2--center doctor<?= $i % 2 ? ' doctor--reverse' : '' ?>">
            <img class="rounded" src="<?= base_url('assets/img/' . $member['photo']) ?>" alt="<?= esc($member['name'], 'attr') ?>" loading="lazy" width="768" height="768">
            <div>
                <h2><?= esc($member['name']) ?></h2>
                <p class="doctor__specialty">
                    Speciality: <?= esc($member['specialty']) ?>
                    <?php if ($member['specialty_es'] !== ''): ?>
                        <br><em>(<?= esc($member['specialty_es']) ?>)</em>
                    <?php endif ?>
                </p>
                <?php if ($member['licenses']): ?>
                    <ul class="doctor__licenses">
                        <?php foreach ($member['licenses'] as $license): ?>
                            <li><?= esc($license) ?></li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
                <ul class="checklist">
                    <?php foreach ($member['studies'] as $study): ?>
                        <li><?= esc($study) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        </div>
    </section>
<?php endforeach ?>

<section class="section">
    <div class="container">
        <header class="section-title section-title--center">
            <span class="eyebrow">Our dear clients</span>
            <h2>What People Say</h2>
        </header>
        <?= $this->include('partials/testimonials') ?>
    </div>
</section>

<?= $this->endSection() ?>
