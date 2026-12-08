<?php
/**
 * Carrusel de testimonios.
 *
 * @var list<array{title: string, text: string, author: string}> $testimonials
 */
$translated = lang('Site.testimonials.translated');
?>
<div class="slider" data-slider>
    <button class="slider__btn slider__btn--prev" type="button" data-slider-prev aria-label="<?= esc(lang('Site.testimonials.prev'), 'attr') ?>">‹</button>
    <div class="slider__track" data-slider-track>
        <?php foreach ($testimonials as $t): ?>
            <figure class="testimonial">
                <h3 class="h4"><?= esc($t['title']) ?></h3>
                <blockquote><p><?= esc($t['text']) ?></p></blockquote>
                <figcaption>
                    <?= esc($t['author']) ?>
                    <?php if ($translated !== ''): ?><small class="testimonial__note"><?= esc($translated) ?></small><?php endif ?>
                </figcaption>
            </figure>
        <?php endforeach ?>
    </div>
    <button class="slider__btn slider__btn--next" type="button" data-slider-next aria-label="<?= esc(lang('Site.testimonials.next'), 'attr') ?>">›</button>
</div>
