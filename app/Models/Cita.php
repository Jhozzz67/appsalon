<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Modelo de una cita reservada por un cliente.
 */
class Cita extends Model
{
    protected $table = 'citas';

    protected $fillable = ['fecha', 'hora', 'usuarioId'];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuarioId');
    }

    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'citas_servicios', 'citaId', 'servicioId')
                    ->withTimestamps();
    }
}