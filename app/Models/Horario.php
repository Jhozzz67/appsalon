<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $table = 'horarios';

    protected $fillable = ['dia_semana', 'abierto', 'apertura', 'cierre', 'pausa_inicio', 'pausa_fin'];

    protected $casts = ['abierto' => 'boolean'];
}