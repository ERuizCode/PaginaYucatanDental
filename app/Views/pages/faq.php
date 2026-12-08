<?php
/**
 * @var CodeIgniter\View\View $this
 * @var list<array>           $faqs
 */

// Datos estructurados FAQPage: permiten a Google entender las preguntas y respuestas de la página.
$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(static fn (array $faq): array => [
        '@type'          => 'Question',
        'name'           => $faq['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($faq['answer']))],
    ], $faqs),
];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= lang('Pages.faq.title') ?><?= $this->endSection() ?>
<?= $this->section('description') ?><?= lang('Pages.faq.description') ?><?= $this->endSection() ?>
<?= $this->section('head') ?><script type="application/ld+json"><?= json_ld($faqSchema) ?></script><?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="container grid-faq">
        <div>
            <header class="section-title">
                <span class="eyebrow"><?= esc(lang('Pages.faq.eyebrow')) ?></span>
                <h1><?= esc(lang('Pages.faq.heading')) ?></h1>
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
        <img class="rounded faq-img" src="<?= base_url('assets/img/faq-img.webp') ?>" alt="<?= esc(lang('Pages.faq.imgAlt'), 'attr') ?>" width="640" height="874" loading="lazy">
    </div>
</section>

<?= $this->include('partials/cta') ?>

<?= $this->endSection() ?>
