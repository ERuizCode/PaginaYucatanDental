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

<?= $this->section('head') ?>
    <!-- SweetAlert2 (MIT), guardado en el proyecto: solo se carga en esta página. -->
    <link rel="stylesheet" href="<?= asset('assets/vendor/sweetalert2/sweetalert2.min.css') ?>">
    <script src="<?= asset('assets/vendor/sweetalert2/sweetalert2.min.js') ?>" defer></script>
    <script src="<?= asset('assets/js/contact.js') ?>" defer></script>
<?= $this->endSection() ?>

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

            <!-- También se puede agendar por WhatsApp -->
            <div class="contact-wa">
                <p><?= esc(lang('Pages.contact.waText')) ?></p>
                <a class="btn btn--wa" href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= view('partials/icon-whatsapp') ?><?= esc(lang('Site.cta.whatsapp')) ?></a>
            </div>

            <?php
            // Avisos del resultado. Con JavaScript, contact.js los muestra en una ventana (SweetAlert2);
            // sin JavaScript se ven aquí como siempre.
            $swal = static fn (string $icon, string $title): string => ' data-swal="' . $icon . '" data-swal-title="' . esc($title, 'attr') . '" data-swal-button="' . esc(lang('Site.form.ok'), 'attr') . '"';
            ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert--success" role="status"<?= $swal('success', lang('Site.form.successTitle')) ?>><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert--error" role="alert"<?= $swal('error', lang('Site.form.errorTitle')) ?>><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif ?>
            <?php if ($errors): ?>
                <div class="alert alert--error" role="alert"<?= $swal('warning', lang('Site.form.checkTitle')) ?>><?= esc(lang('Site.form.checkFields')) ?></div>
            <?php endif ?>

            <form class="form" action="<?= page_url('contact-us') ?>" method="post" novalidate data-sending-title="<?= esc(lang('Site.form.sendingTitle'), 'attr') ?>" data-sending-text="<?= esc(lang('Site.form.sendingText'), 'attr') ?>">
                <?= csrf_field() ?>
                <p class="form__hint"><?= esc(lang('Site.form.requiredHint')) ?></p>
                <!-- Campo trampa contra spam: las personas no lo ven -->
                <div class="form__hp" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <?php foreach (array_chunk($fields, 2) as $row): ?>
                    <div class="form__row">
                        <?php foreach ($row as [$name, $label, $type, $autocomplete, $required]): ?>
                            <label class="form__field">
                                <span><?= esc(lang('Site.form.' . $label)) ?><?= $required ? ' <span class="form__req" aria-hidden="true">*</span>' : ' <span class="form__opt">' . esc(lang('Site.form.optional')) . '</span>' ?></span>
                                <input type="<?= $type ?>" name="<?= $name ?>" value="<?= esc(old($name), 'attr') ?>" autocomplete="<?= $autocomplete ?>"<?= $required ? ' required' : '' ?><?= $invalid($name) ?>>
                                <?= $error($name) ?>
                            </label>
                        <?php endforeach ?>
                    </div>
                <?php endforeach ?>

                <label class="form__field">
                    <span><?= esc(lang('Site.form.message')) ?> <span class="form__req" aria-hidden="true">*</span></span>
                    <textarea name="message" rows="5" required<?= $invalid('message') ?>><?= esc(old('message')) ?></textarea>
                    <?= $error('message') ?>
                </label>

                <label class="form__check">
                    <input type="checkbox" name="privacy" value="1" required<?= old('privacy') ? ' checked' : '' ?><?= $invalid('privacy') ?>>
                    <span><?= lang('Site.form.consent', ['<a href="' . page_url('privacy-notice') . '" target="_blank">' . esc(lang('Site.form.consentLink')) . '</a>']) ?> <span class="form__req" aria-hidden="true">*</span></span>
                </label>
                <?= $error('privacy') ?>

                <button class="btn" type="submit"><?= esc(lang('Site.form.submit')) ?></button>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
