<?php

namespace App\Controllers;

/**
 * Página 404 con el diseño del sitio, en el idioma de la visita.
 */
class Errors extends BaseController
{
    public function notFound(): string
    {
        $this->response->setStatusCode(404);

        return view('pages/not-found');
    }
}
