<?php
/**
 * Página 404 con el diseño del sitio. No se indexa en buscadores.
 *
 * @var CodeIgniter\View\View $this
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= lang('Pages.notFound.title') ?><?= $this->endSection() ?>
<?= $this->section('robots') ?>noindex<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="section not-found">
    <div class="container">
        <p class="not-found__code" aria-hidden="true">404</p>
        <h1><?= esc(lang('Site.notFound.title')) ?></h1>
        <p><?= esc(lang('Site.notFound.text')) ?></p>
        <a class="btn" href="<?= page_url() ?>"><?= esc(lang('Site.notFound.home')) ?></a>
    </div>
</section>

<?= $this->endSection() ?>
