<?php
/**
 * Carrusel de testimonios.
 *
 * @var list<array{title: string, text: string, author: string, source?: string}> $testimonials
 */
$translated = lang('Site.testimonials.translated');
?>
<div class="slider" data-slider data-slider-interval="5000">
    <button class="slider__btn slider__btn--prev" type="button" data-slider-prev aria-label="<?= esc(lang('Site.testimonials.prev'), 'attr') ?>">‹</button>
    <!-- Región enfocable: con el teclado se puede desplazar con las flechas. -->
    <div class="slider__track" data-slider-track tabindex="0" role="region" aria-label="<?= esc(lang('Site.testimonials.region'), 'attr') ?>">
        <?php foreach ($testimonials as $i => $t): ?>
            <figure class="testimonial">
                <h3 class="h4"><?= esc($t['title']) ?></h3>
                <blockquote id="testimonial-text-<?= (int) $i ?>"><p><?= esc($t['text']) ?></p></blockquote>
                <!-- "Leer más": main.js lo muestra solo si el texto se recorta. -->
                <button class="testimonial__more" type="button" data-more hidden aria-expanded="false" aria-controls="testimonial-text-<?= (int) $i ?>" data-label-more="<?= esc(lang('Site.testimonials.more'), 'attr') ?>" data-label-less="<?= esc(lang('Site.testimonials.less'), 'attr') ?>"><?= esc(lang('Site.testimonials.more')) ?></button>
                <figcaption>
                    <?= esc($t['author']) ?>
                    <?php $notes = array_filter([($t['source'] ?? '') === 'google' ? lang('Site.testimonials.sourceGoogle') : '', $translated]); ?>
                    <?php if ($notes !== []): ?><small class="testimonial__note"><?= esc(implode(' · ', $notes)) ?></small><?php endif ?>
                </figcaption>
            </figure>
        <?php endforeach ?>
    </div>
    <button class="slider__btn slider__btn--next" type="button" data-slider-next aria-label="<?= esc(lang('Site.testimonials.next'), 'attr') ?>">›</button>
    <!-- Pausa del avance automático (WCAG 2.2.2). main.js lo muestra solo si hay avance automático. -->
    <button class="slider__pause" type="button" data-slider-pause hidden aria-pressed="false" data-label-pause="<?= esc(lang('Site.testimonials.pause'), 'attr') ?>" data-label-play="<?= esc(lang('Site.testimonials.play'), 'attr') ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true" data-icon-pause><path d="M8 5h3v14H8zM13 5h3v14h-3z"/></svg>
        <svg viewBox="0 0 24 24" aria-hidden="true" data-icon-play hidden><path d="M8 5v14l11-7z"/></svg>
        <span><?= esc(lang('Site.testimonials.pause')) ?></span>
    </button>
</div>

<?php $clinic = config('Clinic'); ?>
<!-- Calificación en Google (dato real, se actualiza a mano en Config/Clinic.php). -->
<div class="rating">
    <span class="rating__stars" aria-hidden="true">★★★★★</span>
    <p class="rating__text">
        <strong><?= esc(lang('Site.testimonials.google', [$clinic->googleRating])) ?></strong>
        · <?= esc(lang('Site.testimonials.googleCount', [$clinic->googleReviewCount])) ?>
    </p>
    <a class="rating__link" href="<?= esc($clinic->googleReviewsUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc(lang('Site.testimonials.googleLink')) ?></a>
</div>
