<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Cabeceras de seguridad para todas las respuestas.
 *
 * - Content-Security-Policy: el navegador solo carga scripts, estilos, fuentes e imágenes del propio sitio,
 *   y solo permite incrustar el mapa de Google. En desarrollo se envía en modo "Report-Only"
 *   para no romper la barra de depuración de CodeIgniter (las infracciones salen en la consola).
 * - HSTS solo cuando la visita llega por HTTPS (en el servidor real).
 */
class SecurityHeaders implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $https = $request->isSecure();

        $csp = implode('; ', array_filter([
            "default-src 'self'",
            "script-src 'self'",
            "style-src 'self'",
            "img-src 'self' data:",
            "font-src 'self'",
            "connect-src 'self'",
            'frame-src https://maps.google.com https://www.google.com https://www.youtube-nocookie.com',
            "form-action 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'none'",
            $https ? 'upgrade-insecure-requests' : null,
        ]));

        $cspHeader = ENVIRONMENT === 'development'
            ? 'Content-Security-Policy-Report-Only'
            : 'Content-Security-Policy';

        $response->setHeader($cspHeader, $csp);
        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->setHeader('X-Frame-Options', 'DENY');
        $response->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->setHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');

        // Estas dos solo tienen efecto bajo https (en local http el navegador las ignora con un aviso).
        if ($https) {
            $response->setHeader('Cross-Origin-Opener-Policy', 'same-origin');
            $response->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // No anunciar la versión de PHP.
        header_remove('X-Powered-By');

        return $response;
    }
}
