<?php
/**
 * Horario del consultorio (pie de página y página de Ubicación).
 *
 * @var string|null $class Clase extra para el <dl> (por ejemplo "hours--light" sobre fondo claro).
 */
$clinic = config('Clinic');
$class  = trim('hours ' . ($class ?? ''));
?>
<dl class="<?= esc($class, 'attr') ?>">
    <?php foreach ($clinic->hours as $day => $time): ?>
        <div>
            <dt><?= esc(lang('Site.days.' . $day)) ?></dt>
            <dd><?= $time === null ? esc(lang('Site.days.closed')) : esc($time[0] . ' - ' . $time[1]) ?></dd>
        </div>
    <?php endforeach ?>
</dl>
