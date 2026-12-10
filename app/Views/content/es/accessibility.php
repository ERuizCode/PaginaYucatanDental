<?php
/**
 * Declaración de accesibilidad. Mantenerla al día cuando cambie el sitio (fecha y limitaciones).
 */
$clinic = config('Clinic');
?>
<p><em>Última revisión: <?= esc($updated) ?></em></p>

<p>En <?= esc($clinic->name) ?> queremos que cualquier persona pueda consultar nuestro sitio, agendar una cita o comunicarse con nosotros, sin importar si tiene alguna discapacidad o usa tecnologías de apoyo.</p>

<h2>Nivel de cumplimiento</h2>
<p>Nuestro objetivo es cumplir las <a href="https://www.w3.org/TR/WCAG22/">Pautas de Accesibilidad para el Contenido Web (WCAG) 2.2</a> en el nivel AA. Consideramos que el sitio es <strong>parcialmente conforme</strong>: la mayor parte cumple, salvo el contenido de terceros descrito más abajo. El sitio no ha sido auditado por una empresa externa.</p>

<h2>Qué hicimos</h2>
<ul>
    <li>Colores con suficiente contraste para leer con facilidad.</li>
    <li>Todo el sitio se puede usar solo con el teclado, con el foco siempre visible.</li>
    <li>Imágenes con descripción para lectores de pantalla, títulos ordenados y un enlace para saltar al contenido.</li>
    <li>Formulario con etiquetas claras, campos obligatorios marcados y mensajes de error que explican cómo corregirlos.</li>
    <li>El sitio se adapta a cualquier pantalla y permite ampliar el texto sin perder información.</li>
    <li>Las animaciones se desactivan si su dispositivo pide reducir el movimiento, y el carrusel de testimonios se puede pausar.</li>
</ul>

<h2>Opciones de accesibilidad</h2>
<p>El botón azul con la figura de accesibilidad, abajo a la derecha, le permite ajustar el sitio a su gusto: tamaño del texto, alto contraste, subrayar enlaces, detener animaciones, letra para dislexia (OpenDyslexic), resaltar el foco del teclado, más espacio entre letras y líneas, y resaltar el inicio de las palabras. Además, todo el sitio usa la letra Atkinson Hyperlegible Next, diseñada para ser fácil de leer.</p>
<p><button class="btn btn--outline a11y-open-btn" type="button" data-a11y-open hidden>Abrir opciones de accesibilidad</button></p>
<p>Sus preferencias se guardan únicamente en su navegador (almacenamiento local); no se envían a nuestro servidor ni se usan para identificarle.</p>

<h2>Limitaciones conocidas</h2>
<ul>
    <li><strong>Mapa de Google</strong> en la página de Ubicación: es contenido de Google y su accesibilidad no depende de nosotros. La dirección completa también aparece como texto en la misma página.</li>
    <li><strong>Video del consultorio</strong> en la portada: se reproduce con el reproductor de YouTube, cuya accesibilidad no depende de nosotros.</li>
    <li><strong>Sitios externos</strong> (hoteles y otros enlaces de la página de Turismo dental): no los controlamos.</li>
</ul>

<h2>Cómo lo evaluamos</h2>
<p>Revisamos el sitio con herramientas automáticas (contraste, nombres de botones y enlaces, orden de títulos y tamaño de las áreas táctiles) y con pruebas manuales de navegación con teclado, en computadora y en celular, en español y en inglés.</p>

<h2>¿Encontró una barrera?</h2>
<p>Si algo del sitio le resulta difícil de usar o necesita la información en otro formato, díganos y le ayudaremos por el medio que prefiera:</p>
<ul>
    <li>Teléfono: <a href="tel:<?= esc($clinic->phoneLink, 'attr') ?>"><?= esc($clinic->phone) ?></a></li>
    <li>Correo: <a href="mailto:<?= esc($clinic->email, 'attr') ?>"><?= esc($clinic->email) ?></a></li>
    <li>WhatsApp: <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer">escríbanos por WhatsApp</a></li>
</ul>
