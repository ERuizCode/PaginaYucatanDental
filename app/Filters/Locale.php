<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Elige el idioma de cada visita sin cambiar las URLs:
 *  1. El idioma que la persona eligió con el botón del encabezado (cookie "lang").
 *  2. Si no eligió, el idioma preferido de su navegador (cabecera Accept-Language).
 *  3. Si no hay ninguno compatible, inglés (el idioma original del sitio).
 *
 * Los buscadores no envían Accept-Language ni cookies, así que siguen viendo el sitio en inglés,
 * igual que hoy: el posicionamiento actual no se ve afectado.
 */
class Locale implements FilterInterface
{
    public const COOKIE = 'lang';

    public function before(RequestInterface $request, $arguments = null)
    {
        if (! $request instanceof IncomingRequest) {
            return null;
        }

        $supported = config('App')->supportedLocales;
        $chosen    = $request->getCookie(self::COOKIE);

        if (is_string($chosen) && in_array($chosen, $supported, true)) {
            $locale = $chosen;
        } elseif ($request->getHeaderLine('Accept-Language') !== '') {
            $locale = $request->negotiate('language', $supported);
        } else {
            $locale = config('App')->defaultLocale;
        }

        $request->setLocale($locale);
        service('language')->setLocale($locale);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // La misma URL puede devolver otro idioma según estas cabeceras: avisarlo a cachés y CDNs.
        $response->appendHeader('Vary', 'Accept-Language, Cookie');
        $response->setHeader('Content-Language', $request->getLocale());

        return $response;
    }
}
