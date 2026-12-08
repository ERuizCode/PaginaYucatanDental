<?php
/**
 * @var CodeIgniter\View\View $this
 * @var list<array>           $testimonials
 */
$clinic = config('Clinic');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="container grid-2 intro">
        <article>
            <img class="rounded" src="<?= base_url('assets/img/sonrisa.jpg') ?>" alt="Patient smile after dental treatment" width="1300" height="650">
            <p><strong class="accent">Yucatan Dental</strong> is a small professional dental practice located in the Centro Historico of Merida, Mexico. Jesús Manuel Sánchez Ruz and Claudia C. Flota Gallareta together provide general dentistry, orthodontic services and some surgical procedures. When more specialized procedures are called for, Dr. Ruz calls upon his network of highly qualified specialists who come to his office for treatment. As a patient, you only need to go to one office and continue under the care of Dr. Jesús Ruz for all your dental needs.</p>
        </article>
        <article>
            <img class="rounded" src="<?= base_url('assets/img/consultorio-yucatan-dental1.jpg') ?>" alt="Dentist treating a patient at Yucatan Dental" width="800" height="493">
            <p>Yucatan Dental’s mission is to provide integrated services with specialists who adhere to the highest standards, to improve the aesthetics and oral health of our patients, increasing their patients’ self confidence in a friendly Yucatan environment. We make friends around the world and continue to be recommended because of the quality of our work and the difference we make in the lives of the patients that we treat.</p>
        </article>
    </div>
</section>

<section class="section section--tight">
    <div class="container features">
        <div class="feature">
            <img src="<?= base_url('assets/img/icon-higiene.png') ?>" alt="" width="64" height="61">
            <div>
                <h5>Oral Hygiene Experts</h5>
                <p>We take care of your smile, let us assist you</p>
            </div>
        </div>
        <div class="feature">
            <img src="<?= base_url('assets/img/icon-estandar.png') ?>" alt="" width="64" height="62">
            <div>
                <h5>Highest standard</h5>
                <p>We use the best technologies for the care of your teeth</p>
            </div>
        </div>
        <div class="feature">
            <img src="<?= base_url('assets/img/icon-ingles.png') ?>" alt="" width="64" height="56">
            <div>
                <h5>Attention in English</h5>
                <p>Don't worry about the language, we provide personalized attention in English</p>
            </div>
        </div>
    </div>
</section>

<section class="dedicated">
    <div class="dedicated__text">
        <h2>Fully dedicated to your dental health</h2>
        <p>Yucatan Dental provides a host of dental services, including Aesthetic and Prosthetic dentistry, Implantology, Orthodontics and integrated dental disciplines with a high standard of care and the assistance of qualified specialists. We use dental software to track our patient records, and digital X-Ray technology. We use technology from Nobel Biocare and Ivoclar Vivodent for prostheses. For dental implants, we use products from Nobel Biocare, 3i and Straumann.</p>
        <img class="signature" src="<?= base_url('assets/img/firma.png') ?>" alt="" loading="lazy">
        <p class="signature__name">Jesús Manuel Sánchez Ruz</p>
    </div>
    <div class="dedicated__media" style="background-image: url('<?= base_url('assets/img/consultorio-equipo.jpg') ?>')">
        <a class="play" href="<?= esc($clinic->videoUrl, 'attr') ?>" target="_blank" rel="noopener" aria-label="Watch our video on YouTube">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
        </a>
    </div>
</section>

<section class="section">
    <div class="container">
        <header class="section-title section-title--center">
            <span class="eyebrow">Our dear clients</span>
            <h2>What People Say</h2>
            <p>Our clients visit us from countries around the world, though the majority of them come from the United States, Canada and Mexico.</p>
        </header>
        <?= $this->include('partials/testimonials') ?>
    </div>
</section>

<?= $this->include('partials/cta') ?>

<section class="ask">
    <div class="ask__media" style="background-image: url('<?= base_url('assets/img/equipo.jpg') ?>')" role="img" aria-label="The Yucatan Dental team"></div>
    <div class="ask__text">
        <h3>Ask about your requirements</h3>
        <a href="mailto:<?= esc($clinic->contactEmail, 'attr') ?>"><?= esc($clinic->contactEmail) ?></a>
    </div>
</section>

<?= $this->endSection() ?>
