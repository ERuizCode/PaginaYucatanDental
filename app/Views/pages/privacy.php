<?php
/**
 * @var CodeIgniter\View\View $this
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= lang('Pages.privacy.title') ?><?= $this->endSection() ?>
<?= $this->section('description') ?><?= lang('Pages.privacy.description') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero page-hero--plain">
    <div class="container">
        <?= view('partials/breadcrumb', ['path' => 'privacy-notice', 'title' => lang('Pages.privacy.title')]) ?>
        <h1><?= esc(lang('Pages.privacy.title')) ?></h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="prose">
            <?= view('content/' . current_locale() . '/privacy', ['updated' => '2026-12-08']) ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
