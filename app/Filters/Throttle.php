<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Limita los envíos del formulario de contacto por dirección IP
 * (5 cada 10 minutos) para frenar spam y abusos.
 */
class Throttle implements FilterInterface
{
    private const MAX_REQUESTS = 5;
    private const SECONDS      = 600;

    public function before(RequestInterface $request, $arguments = null)
    {
        $key = 'contact-' . md5($request->getIPAddress());

        if (service('throttler')->check($key, self::MAX_REQUESTS, self::SECONDS) === false) {
            return redirect()->back()->withInput()->with('error', lang('Site.form.tooMany'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
