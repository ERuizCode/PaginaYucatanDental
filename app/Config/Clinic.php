<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Datos generales del consultorio: se usan en el encabezado, el pie de página,
 * la página de ubicación y los datos estructurados para buscadores.
 */
class Clinic extends BaseConfig
{
    public string $name = 'Yucatan Dental';

    /**
     * Dominio público del sitio. Las URLs canónicas, Open Graph y el sitemap usan siempre
     * este dominio (aunque se navegue en local), para que coincidan con las que Google ya tiene indexadas.
     */
    public string $siteUrl = 'https://yucatandental.com/';

    public string $phone        = '+52 999 924 9895';
    public string $phoneLink    = '+529999249895';
    /** WhatsApp en formato internacional sin "+" ni espacios (se usa en el enlace wa.me). PENDIENTE: confirmar número. */
    public string $whatsapp     = '529999249895';
    public string $email        = 'info@yucatandental.com';
    public string $contactEmail = 'yucatandental@gmail.com';

    /** Redes sociales (pie de página y datos estructurados "sameAs"). */
    public string $facebook = 'https://www.facebook.com/yucatandental';

    public string $street     = 'Calle 53 #518-B, Colonia Centro';
    public string $city       = 'Mérida';
    public string $region     = 'Yucatán';
    public string $postalCode = '97000';
    public string $country    = 'MX';

    public string $mapEmbed = 'https://maps.google.com/maps?q=Calle%2053%20518-B%2C%20Parque%20Santa%20Lucia%2C%20Centro%2C%2097000%20M%C3%A9rida%2C%20Yuc.&t=m&z=17&output=embed&iwloc=near';

    /**
     * Calificación en Google Maps (se muestra junto a las opiniones). ACTUALIZAR A MANO de vez en cuando:
     * revisar la ficha en Google Maps y copiar la calificación y el número de opiniones.
     * Última revisión: 2026-12-08.
     */
    public string $googleRating     = '4.9';
    public int $googleReviewCount   = 42;
    public string $googleReviewsUrl = 'https://maps.google.com/?cid=7219757734976632345';

    public string $videoUrl = 'https://www.youtube.com/watch?v=TMr6HTA_t8Y';
    /** Reproductor de YouTube en modo de privacidad mejorada; solo se carga al presionar reproducir. */
    public string $videoEmbed = 'https://www.youtube-nocookie.com/embed/TMr6HTA_t8Y?autoplay=1&rel=0';

    /**
     * Horario: día (en inglés, clave para traducir y para schema.org) => [abre, cierra] en 24 h, o null si cierra.
     *
     * @var array<string, list<string>|null>
     */
    public array $hours = [
        'Monday'    => ['09:00', '17:00'],
        'Tuesday'   => ['09:00', '17:00'],
        'Wednesday' => ['09:00', '17:00'],
        'Thursday'  => ['09:00', '17:00'],
        'Friday'    => ['09:00', '17:00'],
        'Saturday'  => ['10:00', '13:00'],
        'Sunday'    => null,
    ];

    /**
     * Menú principal: ruta (sin diagonales) => clave de traducción en app/Language/{idioma}/Site.php.
     * Las rutas son las mismas del sitio original.
     *
     * @var array<string, string>
     */
    public array $menu = [
        ''               => 'menu.home',
        'our-services'   => 'menu.services',
        'faq-page'       => 'menu.faq',
        'about-us'       => 'menu.about',
        'dental-tourist' => 'menu.tourist',
        'our-locations'  => 'menu.locations',
        'contact-us'     => 'menu.contact',
    ];

    /**
     * Idiomas disponibles: código => [nombre corto, locale de Open Graph].
     *
     * @var array<string, list<string>>
     */
    public array $languages = [
        'en' => ['EN', 'en_US'],
        'es' => ['ES', 'es_MX'],
    ];
}
