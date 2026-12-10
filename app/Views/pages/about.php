<?php
/**
 * @var CodeIgniter\View\View $this
 * @var list<array>           $team
 * @var list<array>           $testimonials
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= lang('Pages.about.title') ?><?= $this->endSection() ?>
<?= $this->section('description') ?><?= lang('Pages.about.description') ?><?= $this->endSection() ?>

<?php
$people = [];
foreach ($team as $member) {
    $person = [
        '@type'    => 'Person',
        '@id'      => person_id($member['name']),
        'name'     => $member['name'],
        'jobTitle' => $member['specialty'],
        'worksFor' => ['@id' => config('Clinic')->siteUrl . '#dentist'],
    ];
    if (preg_match('/UADY|U\.A\.D\.Y|Universidad Aut[oó]noma de Yucat[aá]n/iu', implode(' ', $member['studies']))) {
        $person['alumniOf'] = ['@type' => 'CollegeOrUniversity', 'name' => 'Universidad Autónoma de Yucatán'];
    }
    if (! empty($member['photo'])) {
        $person['image'] = config('Clinic')->siteUrl . 'assets/img/' . $member['photo'];
    }
    $people[] = $person;
}
$peopleSchema = ['@context' => 'https://schema.org', '@graph' => $people];
?>
<?= $this->section('head') ?><script type="application/ld+json"><?= json_ld($peopleSchema) ?></script><?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero page-hero--plain">
    <div class="container"><h1><?= esc(lang('Pages.about.title')) ?></h1></div>
</section>

<?php foreach ($team as $i => $member): ?>
    <section class="section<?= $i % 2 ? ' section--soft' : '' ?>">
        <div class="container grid-2 grid-2--center doctor<?= $i % 2 ? ' doctor--reverse' : '' ?>">
            <img class="rounded" src="<?= asset('assets/img/' . $member['photo']) ?>" alt="<?= esc($member['specialty'] !== '' ? lang('Pages.about.photoAlt', [$member['name'], $member['specialty']]) : $member['name'], 'attr') ?>" loading="lazy" width="800" height="800">
            <div>
                <h2><?= esc($member['name']) ?></h2>
                <p class="doctor__specialty">
                    <?= esc(lang('Pages.about.specialty')) ?> <?= esc($member['specialty']) ?>
                    <?php if ($member['specialty_es'] !== ''): ?>
                        <br><em<?= current_locale() !== 'es' ? ' lang="es"' : '' ?>>(<?= esc($member['specialty_es']) ?>)</em>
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
            <span class="eyebrow"><?= esc(lang('Pages.home.eyebrow')) ?></span>
            <h2><?= esc(lang('Pages.home.say')) ?></h2>
        </header>
        <?= $this->include('partials/testimonials') ?>
    </div>
</section>

<?= $this->include('partials/cta') ?>

<?= $this->endSection() ?>
