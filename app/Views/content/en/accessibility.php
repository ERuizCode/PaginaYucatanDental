<?php
/**
 * Accessibility statement. Keep it up to date when the site changes (date and limitations).
 */
$clinic = config('Clinic');
?>
<p><em>Last reviewed: <?= esc($updated) ?></em></p>

<p>At <?= esc($clinic->name) ?> we want everyone to be able to use our website, book an appointment or get in touch with us, whether or not they have a disability or use assistive technology.</p>

<h2>Conformance status</h2>
<p>Our goal is to meet the <a href="https://www.w3.org/TR/WCAG22/">Web Content Accessibility Guidelines (WCAG) 2.2</a> at level AA. We consider the site <strong>partially conformant</strong>: most of it meets the standard, except for the third-party content described below. The site has not been audited by an external company.</p>

<h2>What we did</h2>
<ul>
    <li>Colors with enough contrast to read comfortably.</li>
    <li>The whole site can be used with the keyboard alone, with focus always visible.</li>
    <li>Images described for screen readers, ordered headings and a link to skip to the content.</li>
    <li>A form with clear labels, required fields marked and error messages that explain how to fix them.</li>
    <li>The site adapts to any screen and lets you enlarge text without losing information.</li>
    <li>Animations turn off if your device asks to reduce motion, and the testimonials carousel can be paused.</li>
</ul>

<h2>Accessibility options</h2>
<p>The blue button with the accessibility figure, at the bottom right, lets you adjust the site to your needs: text size, high contrast, underlined links, stopping animations, a dyslexia-friendly font (OpenDyslexic), highlighted keyboard focus, more letter and line spacing, and bold word beginnings. In addition, the whole site uses the Atkinson Hyperlegible Next typeface, designed for easy reading.</p>
<p><button class="btn btn--outline a11y-open-btn" type="button" data-a11y-open hidden>Open accessibility options</button></p>
<p>Your preferences are stored only in your browser (local storage); they are not sent to our server or used to identify you.</p>

<h2>Known limitations</h2>
<ul>
    <li><strong>Google map</strong> on the Locations page: it is Google content and its accessibility is outside our control. The full address is also shown as text on the same page.</li>
    <li><strong>Clinic video</strong> on the home page: it plays in the YouTube player, whose accessibility is outside our control.</li>
    <li><strong>External websites</strong> (hotels and other links on the Dental Tourist page): we do not control them.</li>
</ul>

<h2>How we evaluated it</h2>
<p>We reviewed the site with automated tools (contrast, button and link names, heading order and touch target size) and with manual keyboard navigation tests, on desktop and mobile, in Spanish and English.</p>

<h2>Found a barrier?</h2>
<p>If any part of the site is hard to use or you need the information in another format, let us know and we will help you through the channel you prefer:</p>
<ul>
    <li>Phone: <a href="tel:<?= esc($clinic->phoneLink, 'attr') ?>"><?= esc($clinic->phone) ?></a></li>
    <li>Email: <a href="mailto:<?= esc($clinic->email, 'attr') ?>"><?= esc($clinic->email) ?></a></li>
    <li>WhatsApp: <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer">message us on WhatsApp</a></li>
</ul>
