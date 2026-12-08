<?php $clinic = config('Clinic'); ?>
<footer class="site-footer">
    <div class="container site-footer__grid">
        <div>
            <img src="<?= base_url('assets/img/logo-white.png') ?>" alt="<?= esc($clinic->name, 'attr') ?>" width="184" height="17" class="site-footer__logo" loading="lazy">
            <p><?= esc(lang('Site.footer.mission')) ?></p>
            <ul class="social">
                <li>
                    <a href="<?= esc($clinic->facebook, 'attr') ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc(lang('Site.footer.facebook'), 'attr') ?>" title="<?= esc(lang('Site.footer.facebook'), 'attr') ?>">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 3.9v2.3H7.9v3h2.6V21z"/></svg>
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h2 class="h5"><?= lang('Site.footer.hours') ?></h2>
            <dl class="hours">
                <?php foreach ($clinic->hours as $day => $time): ?>
                    <div>
                        <dt><?= esc(lang('Site.days.' . $day)) ?></dt>
                        <dd><?= $time === null ? lang('Site.days.closed') : esc($time[0] . ' - ' . $time[1]) ?></dd>
                    </div>
                <?php endforeach ?>
            </dl>
        </div>

        <div>
            <h2 class="h5"><?= lang('Site.footer.contact') ?></h2>
            <ul class="contact-list">
                <li><a href="tel:<?= esc($clinic->phoneLink, 'attr') ?>"><?= esc($clinic->phone) ?></a></li>
                <li><a href="mailto:<?= esc($clinic->email, 'attr') ?>"><?= esc($clinic->email) ?></a></li>
                <li><?= esc($clinic->street . ', ' . $clinic->postalCode . ' ' . $clinic->city . ', ' . $clinic->region) ?></li>
            </ul>
        </div>

        <div>
            <h2 class="h5"><?= lang('Site.footer.location') ?></h2>
            <a href="<?= page_url('our-locations') ?>">
                <img src="<?= base_url('assets/img/location-yucatan-dental.webp') ?>" alt="<?= esc(lang('Site.footer.mapAlt'), 'attr') ?>" width="560" height="330" loading="lazy" class="site-footer__map">
            </a>
        </div>
    </div>
    <div class="site-footer__bottom">
        <div class="container site-footer__bottom-inner">
            <span>© <?= date('Y') ?> <?= esc($clinic->name) ?>. <?= lang('Site.footer.rights') ?></span>
            <span class="site-footer__legal">
                <a href="<?= page_url('privacy-notice') ?>"><?= lang('Site.menu.privacy') ?></a>
                <a href="<?= page_url('accessibility') ?>"><?= lang('Site.menu.accessibility') ?></a>
            </span>
        </div>
    </div>
</footer>
