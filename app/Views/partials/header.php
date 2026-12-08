<?php
$clinic  = config('Clinic');
$locale  = current_locale();
$current = trim(uri_string(), '/');

// Ruta a la que regresa el botón de idioma (la misma página, con su diagonal final).
$return = $current === '' ? '/' : '/' . $current . '/';
?>
<div class="topbar">
    <div class="container topbar__inner">
        <span class="topbar__item">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            <?= esc(lang('Site.hoursShort')) ?>
        </span>
        <span class="topbar__group">
            <a class="topbar__item" href="tel:<?= esc($clinic->phoneLink, 'attr') ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
                <?= esc($clinic->phone) ?>
            </a>
            <a class="topbar__item" href="mailto:<?= esc($clinic->email, 'attr') ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                <?= esc($clinic->email) ?>
            </a>
        </span>
    </div>
</div>

<header class="site-header" id="site-header">
    <div class="container site-header__inner">
        <a class="site-header__logo" href="<?= page_url() ?>">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="<?= esc($clinic->name, 'attr') ?>" width="184" height="17">
        </a>

        <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" data-label-open="<?= esc(lang('Site.menu.open'), 'attr') ?>" data-label-close="<?= esc(lang('Site.menu.close'), 'attr') ?>">
            <span class="sr-only"><?= lang('Site.menu.open') ?></span>
            <span class="nav-toggle__bar"></span>
        </button>

        <nav class="main-nav" id="main-nav" aria-label="<?= esc(lang('Site.menu.label'), 'attr') ?>">
            <ul>
                <?php foreach ($clinic->menu as $path => $key): ?>
                    <li>
                        <a href="<?= page_url($path) ?>"<?= $current === $path ? ' class="is-active" aria-current="page"' : '' ?>><?= esc(lang('Site.' . $key)) ?></a>
                    </li>
                <?php endforeach ?>
            </ul>

            <!-- Selector de idioma: la URL no cambia, el idioma se guarda en una cookie. -->
            <form class="lang-switch" action="<?= page_url('language') ?>" method="post" aria-label="<?= esc(lang('Site.lang.label'), 'attr') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="return" value="<?= esc($return, 'attr') ?>">
                <?php foreach ($clinic->languages as $code => [$short]): ?>
                    <button type="submit" name="lang" value="<?= $code ?>" lang="<?= $code ?>" title="<?= esc(lang('Site.lang.' . $code), 'attr') ?>" <?= $code === $locale ? 'class="is-active" aria-pressed="true"' : 'aria-pressed="false"' ?>><?= $short ?></button>
                <?php endforeach ?>
            </form>

            <a class="btn btn--sm main-nav__cta" href="<?= page_url('contact-us') ?>"><?= esc(lang('Site.cta.book')) ?></a>
            <!-- Solo en el menú del celular (en escritorio está el botón flotante de WhatsApp) -->
            <a class="btn btn--sm btn--wa main-nav__wa" href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= view('partials/icon-whatsapp') ?><?= esc(lang('Site.cta.whatsapp')) ?></a>
        </nav>
    </div>
</header>
