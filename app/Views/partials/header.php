<?php
$clinic  = config('Clinic');
$current = trim(uri_string(), '/');
$current = $current === '' ? '/' : $current;
?>
<div class="topbar">
    <div class="container topbar__inner">
        <span class="topbar__item">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            <?= esc($clinic->hoursShort) ?>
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
        <a class="site-header__logo" href="<?= site_url('/') ?>">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="<?= esc($clinic->name, 'attr') ?>" width="184" height="17">
        </a>

        <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false">
            <span class="sr-only">Open menu</span>
            <span class="nav-toggle__bar"></span>
        </button>

        <nav class="main-nav" id="main-nav" aria-label="Main">
            <ul>
                <?php foreach ($clinic->menu as $path => $label): ?>
                    <li>
                        <a href="<?= site_url($path) ?>"<?= $current === $path ? ' class="is-active" aria-current="page"' : '' ?>><?= esc($label) ?></a>
                    </li>
                <?php endforeach ?>
            </ul>
        </nav>
    </div>
</header>
