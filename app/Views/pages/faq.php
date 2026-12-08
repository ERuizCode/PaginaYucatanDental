<?php
/**
 * @var CodeIgniter\View\View $this
 * @var list<array>           $faqs
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>FAQ<?= $this->endSection() ?>
<?= $this->section('description') ?>Frequently asked questions about dental treatment at Yucatan Dental in Merida, Mexico.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="container grid-faq">
        <div>
            <header class="section-title">
                <span class="eyebrow">Dental practice</span>
                <h1>Frequently asked questions</h1>
            </header>

            <div class="accordion">
                <?php foreach ($faqs as $i => $faq): ?>
                    <details<?= $i === 0 ? ' open' : '' ?>>
                        <summary><?= esc($faq['question']) ?></summary>
                        <div class="accordion__body"><?= $faq['answer'] /* HTML propio del sitio */ ?></div>
                    </details>
                <?php endforeach ?>
            </div>
        </div>
        <img class="rounded faq-img" src="<?= base_url('assets/img/faq-img.jpg') ?>" alt="Smiling patient" loading="lazy">
    </div>
</section>

<?= $this->include('partials/cta') ?>

<?= $this->endSection() ?>
