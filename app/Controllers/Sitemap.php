<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * sitemap.xml con las URLs canónicas (las mismas del sitio original).
 * Se sirve en /sitemap.xml, la misma dirección que usaba el plugin SEO de WordPress.
 */
class Sitemap extends BaseController
{
    public function index(): ResponseInterface
    {
        $paths = array_merge(array_keys(config('Clinic')->menu), ['privacy-notice', 'accessibility']);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($paths as $path) {
            $xml .= '  <url><loc>' . esc(canonical_url($path)) . '</loc></url>' . "\n";
        }

        $xml .= '</urlset>' . "\n";

        return $this->response->setContentType('application/xml')->setBody($xml);
    }
}
