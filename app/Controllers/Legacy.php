<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Redirige (301) las direcciones de imágenes del WordPress original a las imágenes nuevas,
 * para no perder el posicionamiento en Google Imágenes ni romper enlaces externos.
 * Ej.: /wp-content/uploads/2021/07/drjesus-768x768.jpg -> /assets/img/drjesus.webp
 */
class Legacy extends BaseController
{
    /** Nombre del archivo original (sin tamaño "-800x600") => archivo nuevo en public/assets/img. */
    private const UPLOADS = [
        'logo.png'                        => 'logo.png',
        'logo-white.png'                  => 'logo-white.png',
        '20230413_104738.jpg'             => 'sonrisa.webp',
        'consultorio-yucatan-dental1.jpg' => 'consultorio-yucatan-dental1.webp',
        'h1-icon-img-4-1.png'             => 'icon-higiene.webp',
        'h1-icon-img-5-1.png'             => 'icon-estandar.webp',
        'h1-icon-img-6.png'               => 'icon-ingles.webp',
        'h1-signature-img.png'            => 'firma.webp',
        '8.jpg'                           => 'consultorio-equipo.webp',
        'contachome.jpg'                  => 'equipo.webp',
        'location-yucatan-dental.jpg'     => 'location-yucatan-dental.webp',
        'services-self.jpg'               => 'services-self.webp',
        'services-teehts.jpg'             => 'services-teeth.webp',
        'faq-img.jpg'                     => 'faq-img.webp',
        'contacto.jpg'                    => 'contacto.webp',
        'drjesus.jpg'                     => 'drjesus.webp',
        'dra1.jpg'                        => 'dra1.webp',
        'dra2.jpg'                        => 'dra2.webp',
        'fachada.jpg'                     => 'fachada.webp',
        'our-location.jpg'                => 'our-location.webp',
        'turismo-medicomerida.jpg'        => 'turismo-medicomerida.webp',
    ];

    /**
     * Páginas del WordPress anterior que tienen equivalente en el sitio nuevo => ruta nueva (301).
     * '' = página de inicio. Las rutas con extensión (.xml) se redirigen tal cual, sin diagonal final.
     */
    public const MOVED = [
        'services'          => 'our-services',
        'aboutus'           => 'about-us',
        'our-team'          => 'about-us',
        'team'              => 'about-us',
        'dental-clinic'     => '',
        'main-home'         => '',
        'h-ovi'             => '',
        'sitemap_index.xml' => 'sitemap.xml',
        'wp-sitemap.xml'    => 'sitemap.xml',
    ];

    /**
     * Direcciones que ya no existen y no tienen equivalente (410 "Gone"): contenido de demostración
     * de la plantilla de WordPress (tienda, productos, páginas de ejemplo, blog y doctor de ejemplo),
     * sus sitemaps y rutas internas de WordPress. El 410 le indica a Google que las retire del índice.
     */
    public const GONE = [
        // Tienda de demostración
        'shop', 'shop-2', 'cart-2', 'checkout-2', 'my-account-2',
        'product/(:any)', 'product-category/(:any)', 'product-tag/(:any)',
        // Páginas de ejemplo de la plantilla
        'sample-page', 'sample-page-2', 'landing', '3-columns', '4-columns', '5-columns-wide',
        'pricing-plans', 'pediatric-dentistry',
        // Blog, artículo y taxonomías de demostración
        'blog', 'blog/(:any)', 'health-benefits-of-braces',
        'category/(:any)', 'tag/(:any)', 'author/(:any)',
        'team/(:any)', 'team-category/(:any)', 'clients-category/(:any)',
        // Sitemaps del plugin SEO (el nuevo es /sitemap.xml)
        '(:segment)-sitemap.xml',
        // Rutas internas de WordPress que ya no existen
        'feed', 'comments/feed', 'wp-json', 'wp-json/(:any)',
        'wp-admin', 'wp-admin/(:any)', 'wp-login.php', 'xmlrpc.php',
    ];

    public function moved(): RedirectResponse
    {
        $target = self::MOVED[trim(uri_string(), '/')] ?? null;

        if ($target === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $url = str_contains($target, '.') ? base_url($target) : page_url($target);

        return redirect()->to($url, 301);
    }

    public function gone(): string
    {
        $this->response->setStatusCode(410);

        return view('pages/not-found');
    }

    public function upload(string ...$segments): RedirectResponse
    {
        $file = strtolower(end($segments) ?: '');
        $file = preg_replace('/-\d+x\d+(\.[a-z]+)$/', '$1', $file);

        if (! isset(self::UPLOADS[$file])) {
            throw PageNotFoundException::forPageNotFound();
        }

        return redirect()->to(base_url('assets/img/' . self::UPLOADS[$file]), 301);
    }
}
