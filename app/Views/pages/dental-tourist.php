<?php
/**
 * @var CodeIgniter\View\View $this
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= lang('Pages.tourist.title') ?><?= $this->endSection() ?>
<?= $this->section('description') ?><?= lang('Pages.tourist.description') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero page-hero--tall bg-tourist">
    <div class="container">
        <span class="eyebrow eyebrow--light"><?= esc(lang('Pages.tourist.eyebrow')) ?></span>
        <h1><?= esc(lang('Pages.tourist.heading')) ?></h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="prose">
            <?= view('content/' . current_locale() . '/tourist') ?>
            <p><?= lang('Pages.tourist.cross', [
                '<a href="' . page_url('our-services') . '">' . esc(lang('Pages.tourist.crossServices')) . '</a>',
                '<a href="' . page_url('faq-page') . '">' . esc(lang('Pages.tourist.crossFaq')) . '</a>',
            ]) ?></p>
        </div>
    </div>
</section>

<?= $this->include('partials/cta') ?>

<?= $this->endSection() ?>
