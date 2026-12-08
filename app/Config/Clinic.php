<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Datos generales del consultorio: se usan en el encabezado, el pie de página y la página de ubicación.
 */
class Clinic extends BaseConfig
{
    public string $name = 'Yucatan Dental';

    public string $phone        = '+52 999 924 9895';
    public string $phoneLink    = '+529999249895';
    public string $email        = 'info@yucatandental.com';
    public string $contactEmail = 'yucatandental@gmail.com';

    public string $address = 'Calle 53 #518-B Colonia Centro, Mérida, Yucatán';

    public string $mapEmbed = 'https://maps.google.com/maps?q=Calle%2053%20518-B%2C%20Parque%20Santa%20Lucia%2C%20Centro%2C%2097000%20M%C3%A9rida%2C%20Yuc.&t=m&z=17&output=embed&iwloc=near';

    public string $mission = 'Yucatan Dental’s mission is to provide integrated services with specialists who adhere to the highest standards, to improve the aesthetics and oral health of our patients.';

    public string $videoUrl = 'https://www.youtube.com/watch?v=TMr6HTA_t8Y';

    /** Resumen corto para la barra superior. */
    public string $hoursShort = 'Mon - Fri 9:00-17:00, Sat 10:00-13:00';

    /**
     * Horario de atención.
     *
     * @var array<string, string>
     */
    public array $hours = [
        'Monday'    => '9AM-5PM',
        'Tuesday'   => '9AM-5PM',
        'Wednesday' => '9AM-5PM',
        'Thursday'  => '9AM-5PM',
        'Friday'    => '9AM-5PM',
        'Saturday'  => '10AM-1PM',
        'Sunday'    => 'CLOSED',
    ];

    /**
     * Menú principal: ruta => texto.
     *
     * @var array<string, string>
     */
    public array $menu = [
        '/'              => 'Home',
        'our-services'   => 'Our Services',
        'faq-page'       => 'FAQ',
        'about-us'       => 'About Us',
        'dental-tourist' => 'Dental Tourist',
        'our-locations'  => 'Our Location',
        'contact-us'     => 'Contact Us',
    ];
}
