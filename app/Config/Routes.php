<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Se conservan las mismas URLs del sitio original para no perder posicionamiento en buscadores.
 *
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('our-services', 'Services::index');
$routes->get('faq-page', 'Faq::index');
$routes->get('about-us', 'About::index');
$routes->get('dental-tourist', 'DentalTourist::index');
$routes->get('our-locations', 'Locations::index');
$routes->get('contact-us', 'Contact::index');
$routes->post('contact-us', 'Contact::send');
