<?php

namespace App\Controllers;

use App\Filters\Locale;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Guarda el idioma elegido con el botón del encabezado y regresa a la misma página.
 * La URL de la página no cambia: el idioma se recuerda en una cookie.
 */
class Language extends BaseController
{
    public function switch(): RedirectResponse
    {
        $lang = (string) $this->request->getPost('lang');

        if (! in_array($lang, config('App')->supportedLocales, true)) {
            $lang = config('App')->defaultLocale;
        }

        // Solo se permite regresar a rutas internas del sitio (evita redirecciones a otros dominios).
        $return = (string) $this->request->getPost('return');
        if (! preg_match('#^/[a-z0-9\-/]*$#', $return) || str_starts_with($return, '//')) {
            $return = '/';
        }

        return redirect()->to(base_url(ltrim($return, '/')))
            ->setCookie(Locale::COOKIE, $lang, YEAR, '', '/', '', null, false, 'Lax');
    }
}
