<?php
/**
 * @var CodeIgniter\View\View $this
 */
$errors = validation_errors();
$fields = [
    ['first_name', 'firstName', 'text', 'given-name', true],
    ['last_name', 'lastName', 'text', 'family-name', true],
    ['email', 'email', 'email', 'email', true],
    ['phone', 'phone', 'tel', 'tel', false],
];
$invalid = static fn (string $f): string => isset($errors[$f]) ? ' aria-invalid="true" aria-describedby="err-' . $f . '"' : '';
$error   = static fn (string $f): string => isset($errors[$f]) ? '<small class="form__error" id="err-' . $f . '">' . esc($errors[$f]) . '</small>' : '';
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= lang('Pages.contact.title') ?><?= $this->endSection() ?>
<?= $this->section('description') ?><?= lang('Pages.contact.description') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="container grid-2 grid-2--center">
        <img class="rounded" src="<?= base_url('assets/img/contacto.webp') ?>" alt="<?= esc(lang('Pages.contact.imgAlt'), 'attr') ?>" width="525" height="652" loading="lazy">

        <div>
            <header class="section-title">
                <span class="eyebrow"><?= esc(lang('Pages.contact.eyebrow')) ?></span>
                <h1 class="h2"><?= esc(lang('Pages.contact.heading')) ?></h1>
                <p><?= esc(lang('Pages.contact.text')) ?></p>
            </header>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert--success" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert--error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif ?>
            <?php if ($errors): ?>
                <div class="alert alert--error" role="alert"><?= esc(lang('Site.form.checkFields')) ?></div>
            <?php endif ?>

            <form class="form" action="<?= page_url('contact-us') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <!-- Campo trampa contra spam: las personas no lo ven -->
                <div class="form__hp" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <?php foreach (array_chunk($fields, 2) as $row): ?>
                    <div class="form__row">
                        <?php foreach ($row as [$name, $label, $type, $autocomplete, $required]): ?>
                            <label class="form__field">
                                <span><?= esc(lang('Site.form.' . $label)) ?></span>
                                <input type="<?= $type ?>" name="<?= $name ?>" value="<?= esc(old($name), 'attr') ?>" autocomplete="<?= $autocomplete ?>"<?= $required ? ' required' : '' ?><?= $invalid($name) ?>>
                                <?= $error($name) ?>
                            </label>
                        <?php endforeach ?>
                    </div>
                <?php endforeach ?>

                <label class="form__field">
                    <span><?= esc(lang('Site.form.message')) ?></span>
                    <textarea name="message" rows="5" required<?= $invalid('message') ?>><?= esc(old('message')) ?></textarea>
                    <?= $error('message') ?>
                </label>

                <label class="form__check">
                    <input type="checkbox" name="privacy" value="1" required<?= old('privacy') ? ' checked' : '' ?><?= $invalid('privacy') ?>>
                    <span><?= lang('Site.form.consent', ['<a href="' . page_url('privacy-notice') . '" target="_blank">' . esc(lang('Site.form.consentLink')) . '</a>']) ?></span>
                </label>
                <?= $error('privacy') ?>

                <button class="btn" type="submit"><?= esc(lang('Site.form.submit')) ?></button>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
