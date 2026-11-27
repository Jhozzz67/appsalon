<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class AgifyService
{
    protected string $baseUrl = 'https://api.agify.io';

    /**
     * Predice la edad probable a partir de un nombre.
     * Solo guarda en caché las respuestas correctas (1 hora).
     */
    public function predictAge(string $name): array
    {
        $name = trim($name);
        $cacheKey = 'agify_age_' . md5(mb_strtolower($name));

        $guardado = Cache::get($cacheKey);
        if ($guardado) {
            return $guardado;
        }

        try {
            $response = Http::timeout(10)->get($this->baseUrl, ['name' => $name]);

            if ($response->successful()) {
                $data = $response->json();

                $resultado = [
                    'success'    => true,
                    'name'       => $data['name'] ?? $name,
                    'age'        => $data['age'] ?? null,
                    'count'      => $data['count'] ?? 0,
                    'country_id' => $data['country_id'] ?? null,
                ];

                Cache::put($cacheKey, $resultado, 3600);

                return $resultado;
            }

            return [
                'success' => false,
                'message' => 'Error al consultar la API de Agify (código ' . $response->status() . ')',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error de conexión: ' . $e->getMessage(),
            ];
        }
    }
}