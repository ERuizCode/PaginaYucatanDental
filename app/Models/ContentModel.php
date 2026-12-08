<?php

namespace App\Models;

/**
 * Base de los modelos de contenido.
 *
 * El contenido vive en app/Content/{idioma}/{archivo}.php y se carga según el idioma activo,
 * con el inglés como respaldo si falta una traducción.
 *
 * Cuando se agregue base de datos, los modelos hijos pueden extender CodeIgniter\Model
 * y conservar los mismos métodos públicos: los controladores y las vistas no cambian.
 */
abstract class ContentModel
{
    /** Nombre del archivo de contenido, sin extensión. */
    protected string $file;

    private ?array $rows = null;

    public function findAll(): array
    {
        return $this->rows ??= $this->load();
    }

    protected function load(): array
    {
        $locale = service('request')->getLocale() ?: 'en';

        foreach ([$locale, 'en'] as $lang) {
            $path = APPPATH . "Content/{$lang}/{$this->file}.php";

            if (is_file($path)) {
                return require $path;
            }
        }

        return [];
    }
}
