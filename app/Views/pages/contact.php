<?php
/**
 * @var CodeIgniter\View\View $this
 */
$errors = validation_errors();
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Contact Us<?= $this->endSection() ?>
<?= $this->section('description') ?>Request an appointment at Yucatan Dental in Merida, Mexico.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="container grid-2 grid-2--center">
        <img class="rounded" src="<?= base_url('assets/img/contacto.jpg') ?>" alt="Yucatan Dental reception" loading="lazy">

        <div>
            <header class="section-title">
                <span class="eyebrow">Get in touch</span>
                <h1 class="h2">Request an Appointment</h1>
                <p>Yucatan Dental will take good care of you and your dental needs. We welcome your questions, which we will answer as quickly and thoroughly as possible so that you can make your decisions.</p>
            </header>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert--success" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert--error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif ?>
            <?php if ($errors): ?>
                <div class="alert alert--error" role="alert">Please check the highlighted fields.</div>
            <?php endif ?>

            <form class="form" action="<?= site_url('contact-us') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <!-- Campo trampa contra spam: las personas no lo ven -->
                <div class="form__hp" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="form__row">
                    <?php foreach (['first_name' => 'First Name', 'last_name' => 'Last Name'] as $field => $label): ?>
                        <label class="form__field">
                            <span><?= $label ?></span>
                            <input type="text" name="<?= $field ?>" value="<?= esc(old($field), 'attr') ?>" autocomplete="<?= $field === 'first_name' ? 'given-name' : 'family-name' ?>" required<?= isset($errors[$field]) ? ' aria-invalid="true"' : '' ?>>
                            <?php if (isset($errors[$field])): ?><small class="form__error"><?= esc($errors[$field]) ?></small><?php endif ?>
                        </label>
                    <?php endforeach ?>
                </div>
                <div class="form__row">
                    <label class="form__field">
                        <span>E-mail Address</span>
                        <input type="email" name="email" value="<?= esc(old('email'), 'attr') ?>" autocomplete="email" required<?= isset($errors['email']) ? ' aria-invalid="true"' : '' ?>>
                        <?php if (isset($errors['email'])): ?><small class="form__error"><?= esc($errors['email']) ?></small><?php endif ?>
                    </label>
                    <label class="form__field">
                        <span>Phone Number</span>
                        <input type="tel" name="phone" value="<?= esc(old('phone'), 'attr') ?>" autocomplete="tel"<?= isset($errors['phone']) ? ' aria-invalid="true"' : '' ?>>
                        <?php if (isset($errors['phone'])): ?><small class="form__error"><?= esc($errors['phone']) ?></small><?php endif ?>
                    </label>
                </div>
                <label class="form__field">
                    <span>Message</span>
                    <textarea name="message" rows="5" required<?= isset($errors['message']) ? ' aria-invalid="true"' : '' ?>><?= esc(old('message')) ?></textarea>
                    <?php if (isset($errors['message'])): ?><small class="form__error"><?= esc($errors['message']) ?></small><?php endif ?>
                </label>
                <button class="btn" type="submit">Send Request</button>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
