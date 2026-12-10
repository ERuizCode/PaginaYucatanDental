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

        // Vista y contenido de cada página (para la fecha de última modificación).
        $views = [
            ''               => ['pages/home.php', 'Content/en/testimonials.php'],
            'our-services'   => ['pages/services.php', 'Content/en/services.php'],
            'faq-page'       => ['pages/faq.php', 'Content/en/faqs.php'],
            'about-us'       => ['pages/about.php', 'Content/en/team.php', 'Content/en/testimonials.php'],
            'dental-tourist' => ['pages/dental-tourist.php', 'Views/content/en/tourist.php'],
            'our-locations'  => ['pages/locations.php'],
            'contact-us'     => ['pages/contact.php'],
            'privacy-notice' => ['pages/privacy.php', 'Views/content/en/privacy.php'],
            'accessibility'  => ['pages/accessibility.php', 'Views/content/en/accessibility.php'],
        ];

        foreach ($paths as $path) {
            $files = array_merge(['Language/en/Pages.php'], array_map(
                static fn (string $f): string => str_starts_with($f, 'pages/') ? 'Views/' . $f : $f,
                $views[$path] ?? [],
            ));
            $time = 0;

            foreach ($files as $file) {
                if (is_file(APPPATH . $file)) {
                    $time = max($time, (int) filemtime(APPPATH . $file));
                }
            }

            $xml .= '  <url><loc>' . esc(canonical_url($path)) . '</loc>'
                . ($time > 0 ? '<lastmod>' . date('Y-m-d', $time) . '</lastmod>' : '')
                . '</url>' . "\n";
        }

        $xml .= '</urlset>' . "\n";

        return $this->response->setContentType('application/xml')->setBody($xml);
    }
}
