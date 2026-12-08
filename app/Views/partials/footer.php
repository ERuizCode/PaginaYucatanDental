<?php $clinic = config('Clinic'); ?>
<footer class="site-footer">
    <div class="container site-footer__grid">
        <div>
            <img src="<?= base_url('assets/img/logo-white.png') ?>" alt="<?= esc($clinic->name, 'attr') ?>" width="184" height="17" class="site-footer__logo">
            <p><?= esc($clinic->mission) ?></p>
        </div>

        <div>
            <h5>Work Hours</h5>
            <dl class="hours">
                <?php foreach ($clinic->hours as $day => $time): ?>
                    <div><dt><?= esc($day) ?></dt><dd><?= esc($time) ?></dd></div>
                <?php endforeach ?>
            </dl>
        </div>

        <div>
            <h5>Contact Info</h5>
            <ul class="contact-list">
                <li><a href="tel:<?= esc($clinic->phoneLink, 'attr') ?>"><?= esc($clinic->phone) ?></a></li>
                <li><a href="mailto:<?= esc($clinic->email, 'attr') ?>"><?= esc($clinic->email) ?></a></li>
                <li><?= esc($clinic->address) ?></li>
            </ul>
        </div>

        <div>
            <h5>Our Location</h5>
            <a href="<?= site_url('our-locations') ?>">
                <img src="<?= base_url('assets/img/location-yucatan-dental.jpg') ?>" alt="Map of Yucatan Dental location" loading="lazy" class="site-footer__map">
            </a>
        </div>
    </div>
    <div class="site-footer__bottom">
        <div class="container">© <?= date('Y') ?> <?= esc($clinic->name) ?>. All rights reserved.</div>
    </div>
</footer>
