<?php

/**
 * Funciones de apoyo para las vistas del sitio.
 */

if (! function_exists('page_url')) {
    /**
     * URL interna de una página, siempre con diagonal final como en el sitio original
     * (ej. /our-services/), para no crear direcciones nuevas a ojos de los buscadores.
     */
    function page_url(string $path = ''): string
    {
        $path = trim($path, '/');

        return $path === '' ? base_url('/') : base_url($path . '/');
    }
}

if (! function_exists('canonical_url')) {
    /**
     * URL canónica pública (dominio real, https, con diagonal final) de la página actual o de una ruta dada.
     */
    function canonical_url(?string $path = null): string
    {
        $path ??= uri_string();
        $path = trim($path, '/');

        return rtrim(config('Clinic')->siteUrl, '/') . '/' . ($path === '' ? '' : $path . '/');
    }
}

if (! function_exists('asset')) {
    /**
     * URL de un archivo de public/ con su fecha de modificación como versión,
     * para que el navegador pueda guardarlo en caché un año y aun así reciba los cambios.
     */
    function asset(string $path): string
    {
        $path = ltrim($path, '/');
        $file = FCPATH . $path;

        return base_url($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}

if (! function_exists('json_ld')) {
    /**
     * JSON seguro para incrustar en <script type="application/ld+json"> (no puede cerrar la etiqueta).
     */
    function json_ld(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR);
    }
}

if (! function_exists('whatsapp_url')) {
    /**
     * Enlace de WhatsApp del consultorio con un mensaje inicial en el idioma de la visita.
     * Es un enlace normal (no carga código de WhatsApp en la página).
     */
    function whatsapp_url(): string
    {
        return 'https://wa.me/' . config('Clinic')->whatsapp . '?text=' . rawurlencode(lang('Site.cta.whatsappMsg'));
    }
}

if (! function_exists('current_locale')) {
    function current_locale(): string
    {
        return service('request')->getLocale();
    }
}

if (! function_exists('person_id')) {
    /**
     * Identificador (@id) schema.org de un miembro del equipo, el mismo en todas las páginas
     * (el consultorio lo enlaza como empleado y "Sobre nosotros" lo describe).
     */
    function person_id(string $name): string
    {
        $ascii = strtr($name, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N']);
        $slug  = strtolower(trim((string) preg_replace('/[^A-Za-z0-9]+/', '-', $ascii), '-'));

        return config('Clinic')->siteUrl . 'about-us/#' . $slug;
    }
}
