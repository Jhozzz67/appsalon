<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\DiaBloqueado;
use App\Models\Horario;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    private const DIAS = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 0 => 'Domingo'];

    public function index()
    {
        return view('horarios.index', [
            'dias'       => self::DIAS,
            'horarios'   => Horario::all()->keyBy('dia_semana'),
            'bloqueados' => DiaBloqueado::where('fecha', '>=', today())->orderBy('fecha')->get(),
        ]);
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'dias'                 => 'required|array',
            'dias.*.apertura'      => 'required|date_format:H:i',
            'dias.*.cierre'        => 'required|date_format:H:i',
            'dias.*.pausa_inicio'  => 'nullable|date_format:H:i',
            'dias.*.pausa_fin'     => 'nullable|date_format:H:i',
        ]);

        foreach (self::DIAS as $numero => $nombre) {
            $d = $request->input("dias.$numero");
            if (! $d) {
                continue;
            }

            $abierto = isset($d['abierto']);

            if ($abierto && $d['cierre'] <= $d['apertura']) {
                return back()->withErrors(['dias' => "El {$nombre}: la hora de cierre debe ser mayor que la de apertura."])->withInput();
            }

            $pi = $d['pausa_inicio'] ?? null;
            $pf = $d['pausa_fin'] ?? null;

            if (($pi && ! $pf) || (! $pi && $pf) || ($pi && $pf && $pf <= $pi)) {
                return back()->withErrors(['dias' => "El {$nombre}: revisa la pausa (inicio y fin, con fin mayor que inicio)."])->withInput();
            }

            Horario::updateOrCreate(
                ['dia_semana' => $numero],
                [
                    'abierto'      => $abierto,
                    'apertura'     => $d['apertura'],
                    'cierre'       => $d['cierre'],
                    'pausa_inicio' => $pi ?: null,
                    'pausa_fin'    => $pf ?: null,
                ]
            );
        }

        return back()->with('success', 'Horario actualizado.');
    }

    public function bloquear(Request $request)
    {
        $datos = $request->validate([
            'fecha'  => 'required|date|after_or_equal:today|unique:dias_bloqueados,fecha',
            'motivo' => 'nullable|string|max:120',
        ], [
            'fecha.unique' => 'Ese día ya está bloqueado.',
        ]);

        DiaBloqueado::create($datos);

        $existentes = Cita::whereDate('fecha', $datos['fecha'])->count();
        $aviso = $existentes > 0 ? " Ojo: ya hay {$existentes} cita(s) agendadas ese día." : '';

        return back()->with('success', 'Día bloqueado.' . $aviso);
    }

    public function desbloquear(DiaBloqueado $bloqueo)
    {
        $bloqueo->delete();

        return back()->with('success', 'Día desbloqueado.');
    }
}