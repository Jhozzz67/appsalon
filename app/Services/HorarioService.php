<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\DiaBloqueado;
use App\Models\Horario;
use Carbon\Carbon;

/**
 * Horas de atención del salón. La web y la API usan esta misma clase.
 */
class HorarioService
{
    /** Horario por defecto, solo si la tabla "horarios" está vacía */
    public static function horas(): array
    {
        return ['09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];
    }

    /** Horas que el salón atiende ese día (sin quitar las ya ocupadas) */
    public static function horasParaFecha(string $fecha): array
    {
        $dia = Carbon::parse($fecha)->startOfDay();

        if (DiaBloqueado::whereDate('fecha', $dia->toDateString())->exists()) {
            return [];
        }

        $h = Horario::where('dia_semana', $dia->dayOfWeek)->first();

        if (! $h) {
            return $dia->dayOfWeek === 0 ? [] : self::horas();
        }

        if (! $h->abierto) {
            return [];
        }

        $inicioPausa = $h->pausa_inicio ? substr($h->pausa_inicio, 0, 5) : null;
        $finPausa = $h->pausa_fin ? substr($h->pausa_fin, 0, 5) : null;

        $actual = Carbon::createFromFormat('H:i', substr($h->apertura, 0, 5));
        $limite = Carbon::createFromFormat('H:i', substr($h->cierre, 0, 5));

        $horas = [];
        while ($actual->lt($limite)) {
            $slot = $actual->format('H:i');
            $enPausa = $inicioPausa && $finPausa && $slot >= $inicioPausa && $slot < $finPausa;

            if (! $enPausa) {
                $horas[] = $slot;
            }

            $actual->addHour();
        }

        return $horas;
    }

    /** Horas libres: atendidas ese día, sin cita y (si es hoy) que no hayan pasado */
    public static function disponibles(string $fecha, ?int $ignorarCitaId = null): array
    {
        $ocupadas = Cita::whereDate('fecha', Carbon::parse($fecha)->toDateString())
            ->when($ignorarCitaId, fn ($q) => $q->where('id', '!=', $ignorarCitaId))
            ->pluck('hora')
            ->map(fn ($h) => substr($h, 0, 5))
            ->all();

        $horas = array_values(array_diff(self::horasParaFecha($fecha), $ocupadas));

        if (Carbon::parse($fecha)->isToday()) {
            $ahora = now()->format('H:i');
            $horas = array_values(array_filter($horas, fn ($h) => $h > $ahora));
        }

        return $horas;
    }
}