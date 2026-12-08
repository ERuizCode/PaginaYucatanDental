<?php
/**
 * Carrusel de testimonios.
 *
 * @var list<array{title: string, text: string, author: string}> $testimonials
 */
?>
<div class="slider" data-slider>
    <button class="slider__btn slider__btn--prev" type="button" data-slider-prev aria-label="Previous testimonial">‹</button>
    <div class="slider__track" data-slider-track>
        <?php foreach ($testimonials as $t): ?>
            <figure class="testimonial">
                <h4><?= esc($t['title']) ?></h4>
                <blockquote><p><?= esc($t['text']) ?></p></blockquote>
                <figcaption><?= esc($t['author']) ?></figcaption>
            </figure>
        <?php endforeach ?>
    </div>
    <button class="slider__btn slider__btn--next" type="button" data-slider-next aria-label="Next testimonial">›</button>
</div>
