<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Modelo de un servicio del salón (corte, tinte, manicure, etc.).
 */
class Servicio extends Model
{
    protected $table = 'servicios';

    protected $fillable = ['nombre', 'precio', 'duracion'];

    protected $casts = [
        'precio' => 'decimal:2',
    ];

    public function citas(): BelongsToMany
    {
        return $this->belongsToMany(Cita::class, 'citas_servicios', 'servicioId', 'citaId')
                    ->withTimestamps();
    }
}