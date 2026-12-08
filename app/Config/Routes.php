<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Se conservan exactamente las URLs del sitio original (con diagonal final, ver public/.htaccess)
 * para no perder el posicionamiento en buscadores.
 *
 * Las páginas responden a GET y HEAD: HEAD lo usan buscadores y monitores de disponibilidad.
 * El idioma no cambia la URL: se elige por cookie o por el navegador (ver App\Filters\Locale).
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
    'privacy-notice' => 'Privacy::index', // página nueva (Aviso de Privacidad)
    'accessibility'  => 'Accessibility::index', // página nueva (Declaración de accesibilidad)
];

foreach ($pages as $path => $handler) {
    $routes->match(['GET', 'HEAD'], $path, $handler);
}

// Formulario de contacto: máximo 5 envíos cada 10 minutos por IP.
$routes->post('contact-us', 'Contact::send', ['filter' => 'throttle']);

// Botón de idioma del encabezado.
$routes->post('language', 'Language::switch');

// Sitemap en la misma dirección que usaba el plugin SEO de WordPress.
$routes->match(['GET', 'HEAD'], 'sitemap.xml', 'Sitemap::index');

// Imágenes del WordPress original -> imágenes nuevas (301).
$routes->get('wp-content/uploads/(:any)', 'Legacy::upload/$1');

// Páginas viejas del WordPress con equivalente -> página nueva (301),
// y contenido de demostración que ya no existe -> 410. Ver App\Controllers\Legacy.
foreach (array_keys(\App\Controllers\Legacy::MOVED) as $from) {
    $routes->match(['GET', 'HEAD'], $from, 'Legacy::moved');
}
foreach (\App\Controllers\Legacy::GONE as $pattern) {
    $routes->match(['GET', 'HEAD'], $pattern, 'Legacy::gone');
}

// Página 404 con el diseño del sitio.
$routes->set404Override('App\Controllers\Errors::notFound');
