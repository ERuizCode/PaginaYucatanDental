<?php
/**
 * Aviso de Privacidad integral (LFPDPPP). BORRADOR: debe revisarlo un abogado o el responsable
 * del consultorio antes de publicar (nombre legal del responsable, domicilio y fecha).
 */
$clinic = config('Clinic');
?>
<p><em>Última actualización: <?= esc($updated) ?></em></p>

<h2>1. Responsable de sus datos personales</h2>
<p><?= esc($clinic->name) ?> (Dr. Jesús Manuel Sánchez Ruz), con domicilio en <?= esc($clinic->street) ?>, C.P. <?= esc($clinic->postalCode) ?>, <?= esc($clinic->city) ?>, <?= esc($clinic->region) ?>, México, es responsable del uso y la protección de sus datos personales, conforme a la Ley Federal de Protección de Datos Personales en Posesión de los Particulares.</p>

<h2>2. Datos que recabamos</h2>
<p>Por medio del formulario de contacto de este sitio recabamos: nombre, apellidos, correo electrónico, teléfono (opcional) y el mensaje que usted escriba.</p>
<p>Le pedimos <strong>no incluir información de salud</strong> en el formulario. Si decide hacerlo, esa información se considera un dato personal sensible y, al enviarla, nos otorga su consentimiento expreso para tratarla únicamente con las finalidades descritas en este aviso. Los datos clínicos de su tratamiento se recaban en el consultorio y se rigen por el aviso de privacidad que se le entrega en persona y por la NOM-004-SSA3-2012 del expediente clínico.</p>

<h2>3. Finalidades</h2>
<p>Usamos sus datos para:</p>
<ul>
    <li>Responder sus preguntas y solicitudes de información.</li>
    <li>Agendar, confirmar o reprogramar citas.</li>
    <li>Enviarle presupuestos o la información que nos solicite.</li>
</ul>
<p>No usamos sus datos para publicidad ni los vendemos a nadie.</p>

<h2>4. Transferencias</h2>
<p>No compartimos sus datos con terceros, salvo cuando lo exija una autoridad competente o lo permita el artículo 37 de la Ley. Para enviar los mensajes del formulario usamos un proveedor de correo electrónico que actúa como encargado y solo trata los datos por cuenta nuestra.</p>

<h2>5. Derechos ARCO y revocación del consentimiento</h2>
<p>Usted tiene derecho a conocer qué datos tenemos (Acceso), a pedir que se corrijan (Rectificación), que se eliminen (Cancelación) o a oponerse a su uso (Oposición), así como a revocar su consentimiento. Para ejercerlos, envíe un correo a <a href="mailto:<?= esc($clinic->email, 'attr') ?>"><?= esc($clinic->email) ?></a> con su nombre, un medio para responderle, una copia de su identificación y la descripción clara de lo que solicita. Le responderemos en un máximo de 20 días hábiles y, si procede, haremos efectiva su solicitud dentro de los 15 días hábiles siguientes.</p>

<h2>6. Cookies</h2>
<p>Este sitio solo usa cookies técnicas necesarias para su funcionamiento: una de sesión, una de seguridad del formulario (protección CSRF) y otra que recuerda el idioma que eligió. No usamos cookies de publicidad ni de rastreo.</p>
<p>El mapa de la página de Ubicación y el video de la portada son servicios de Google (Google Maps y YouTube). Ninguno de los dos se carga hasta que usted lo pide: el mapa, al presionar «Mostrar el mapa», y el video, al presionar reproducir (usa el modo de privacidad mejorada de YouTube). Al usarlos, Google puede guardar datos conforme a su propia política de privacidad.</p>

<h2>7. Cambios a este aviso</h2>
<p>Cualquier cambio a este Aviso de Privacidad se publicará en esta misma página.</p>
