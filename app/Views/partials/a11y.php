<?php
/**
 * Botón y panel de accesibilidad (propio, sin servicios externos).
 * Necesita JavaScript (main.js), por eso empieza oculto y main.js lo muestra.
 * Las preferencias se guardan en localStorage y a11y-init.js las aplica al cargar.
 */
$options = [
    'contrast' => '<circle cx="12" cy="12" r="9"/><path d="M12 3v18" /><path d="M12 3a9 9 0 0 1 0 18z" fill="currentColor"/>',
    'links'    => '<path d="M10 14a4 4 0 0 0 5.66 0l3-3a4 4 0 0 0-5.66-5.66l-1 1"/><path d="M14 10a4 4 0 0 0-5.66 0l-3 3a4 4 0 0 0 5.66 5.66l1-1"/>',
    'motion'   => '<circle cx="12" cy="12" r="9"/><path d="M10 9v6M14 9v6"/>',
    'font'     => '<path d="M3 19 8 5l5 14M4.8 14h6.4"/><path d="M20 19v-6a3 3 0 0 0-5.5-1.6M20 16.5a3 2.5 0 1 1-3-2.5h3"/>',
    'dyslexic' => '<path d="M5 19V5h4.5a7 7 0 0 1 0 14z" stroke-width="2.4"/><path d="M15.5 19c0-3 1-4.5 2.8-4.5S21 16 21 19"/>',
    'spacing'  => '<path d="M4 6h16M4 12h16M4 18h10"/>',
    'focus'    => '<rect x="4" y="7" width="16" height="10" rx="2"/><path d="M2 4h4M18 4h4M2 20h4M18 20h4"/>',
    'wordstart' => '<path d="M7 5h5a3.5 3.5 0 0 1 0 7H7zM7 12h6a3.5 3.5 0 0 1 0 7H7z" stroke-width="2.6"/>',
];
?>
<div class="a11y" data-a11y hidden>
    <button class="a11y__toggle" type="button" aria-expanded="false" aria-controls="a11y-panel" aria-label="<?= esc(lang('Site.a11y.button'), 'attr') ?>" title="<?= esc(lang('Site.a11y.button'), 'attr') ?>" data-label="<?= esc(lang('Site.a11y.button'), 'attr') ?>" data-label-active="<?= esc(lang('Site.a11y.active'), 'attr') ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="4.5" r="2"/><path d="M4 8.5c2.6.8 5.3 1.2 8 1.2s5.4-.4 8-1.2l.5 1.9c-2.1.7-4.3 1.1-6.5 1.3V14l2.2 7.3-1.9.6L12 15.5l-2.3 6.4-1.9-.6L10 14v-2.3c-2.2-.2-4.4-.6-6.5-1.3z"/></svg>
        <span class="a11y__badge" data-a11y-badge hidden aria-hidden="true"></span>
    </button>

    <div class="a11y__panel" id="a11y-panel" role="dialog" aria-labelledby="a11y-title" hidden>
        <div class="a11y__head">
            <h2 class="a11y__title" id="a11y-title"><?= esc(lang('Site.a11y.title')) ?></h2>
            <button class="a11y__close" type="button" data-a11y-close aria-label="<?= esc(lang('Site.a11y.close'), 'attr') ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <fieldset class="a11y__group">
            <legend><?= esc(lang('Site.a11y.textSize')) ?></legend>
            <div class="a11y__sizes">
                <?php foreach ([[0, 'normal', 'A'], [1, 'large', 'A+'], [2, 'xlarge', 'A++']] as [$level, $key, $sample]): ?>
                    <button type="button" data-a11y-text="<?= $level ?>" aria-pressed="false">
                        <span class="a11y__sample" aria-hidden="true"><?= $sample ?></span>
                        <span class="a11y__size-name"><?= esc(lang('Site.a11y.' . $key)) ?></span>
                    </button>
                <?php endforeach ?>
            </div>
        </fieldset>

        <?php foreach ($options as $key => $icon): ?>
            <button class="a11y__option" type="button" data-a11y-toggle="<?= $key ?>" aria-pressed="false">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><?= $icon ?></svg>
                <span><?= esc(lang('Site.a11y.' . $key)) ?></span>
            </button>
        <?php endforeach ?>

        <button class="a11y__reset" type="button" data-a11y-reset><?= esc(lang('Site.a11y.reset')) ?></button>
        <p class="a11y__note"><?= esc(lang('Site.a11y.note')) ?> <a href="<?= page_url('accessibility') ?>"><?= esc(lang('Site.a11y.statement')) ?></a></p>
    </div>
</div>
