<?php

namespace App\Models;

/**
 * Servicios dentales con precios aproximados (MX pesos).
 */
class ServiceModel extends ContentModel
{
    protected string $file = 'services';

    /**
     * Un servicio por su slug, o null si no existe.
     */
    public function findBySlug(string $slug): ?array
    {
        foreach ($this->findAll() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }
}
