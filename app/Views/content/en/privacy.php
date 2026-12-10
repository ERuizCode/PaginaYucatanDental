<?php
/**
 * Traducción al inglés del Aviso de Privacidad. La versión que vale legalmente es la de español.
 * BORRADOR: revisar junto con app/Views/content/es/privacy.php.
 */
$clinic = config('Clinic');
?>
<p><em>Last updated: <?= esc($updated) ?>. This is a courtesy translation; the Spanish version is the legally binding one.</em></p>

<h2>1. Who is responsible for your personal data</h2>
<p><?= esc($clinic->name) ?> (Dr. Jesús Manuel Sánchez Ruz), located at <?= esc($clinic->street) ?>, ZIP <?= esc($clinic->postalCode) ?>, <?= esc($clinic->city) ?>, <?= esc($clinic->region) ?>, Mexico, is responsible for the use and protection of your personal data, under Mexico's Federal Law on the Protection of Personal Data Held by Private Parties.</p>

<h2>2. Data we collect</h2>
<p>Through the contact form on this website we collect: first name, last name, e-mail address, phone number (optional) and the message you write.</p>
<p>Please <strong>do not include health information</strong> in the form. If you choose to do so, that information is sensitive personal data and, by sending it, you give us your express consent to process it only for the purposes described in this notice. The clinical data of your treatment is collected at the office and is governed by the privacy notice given to you in person and by the Mexican clinical records standard (NOM-004-SSA3-2012).</p>

<h2>3. Purposes</h2>
<p>We use your data to:</p>
<ul>
    <li>Answer your questions and requests for information.</li>
    <li>Schedule, confirm or reschedule appointments.</li>
    <li>Send you quotes or the information you ask for.</li>
</ul>
<p>We do not use your data for advertising and we never sell it.</p>

<h2>4. Transfers</h2>
<p>We do not share your data with third parties, except when required by a competent authority or allowed by article 37 of the Law. To deliver the messages from the form we use an e-mail provider that acts as a processor and handles the data only on our behalf.</p>

<h2>5. Your ARCO rights and withdrawal of consent</h2>
<p>You have the right to know what data we hold (Access), to have it corrected (Rectification) or deleted (Cancellation), to object to its use (Opposition), and to withdraw your consent. To exercise these rights, e-mail <a href="mailto:<?= esc($clinic->email, 'attr') ?>"><?= esc($clinic->email) ?></a> with your name, a way to reply to you, a copy of your ID and a clear description of your request. We will answer within 20 business days and, if your request is granted, carry it out within the following 15 business days.</p>

<h2>6. Cookies</h2>
<p>This website only uses technical cookies required for it to work: a session cookie, a form security cookie (CSRF protection) and one that remembers the language you chose. We do not use advertising or tracking cookies.</p>
<p>The map on the Locations page and the video on the home page are Google services (Google Maps and YouTube). Neither loads until you ask for it: the map when you press “Show the map”, and the video when you press play (it uses YouTube's privacy-enhanced mode). When you use them, Google may store data under its own privacy policy.</p>

<h2>7. Changes to this notice</h2>
<p>Any change to this Privacy Notice will be published on this page.</p>
