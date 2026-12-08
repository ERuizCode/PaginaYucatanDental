<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Se conservan las mismas URLs del sitio original para no perder posicionamiento en buscadores.
 *
 * Las páginas responden a GET y HEAD: HEAD lo usan buscadores y monitores de disponibilidad
 * para comprobar que una página existe sin descargarla.
 *
 * @var RouteCollection $routes
 */
$pages = [
    '/'              => 'Home::index',
    'our-services'   => 'Services::index',
    'faq-page'       => 'Faq::index',
    'about-us'       => 'About::index',
    'dental-tourist' => 'DentalTourist::index',
    'our-locations'  => 'Locations::index',
    'contact-us'     => 'Contact::index',
];

foreach ($pages as $path => $handler) {
    $routes->match(['GET', 'HEAD'], $path, $handler);
}

$routes->post('contact-us', 'Contact::send');
