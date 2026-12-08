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
