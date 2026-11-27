<?php

namespace App\Http\Controllers;

use App\Mail\CitaConfirmada;
use App\Models\Cita;
use App\Models\Servicio;
use App\Services\HorarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Reserva de citas.
 * - El cliente reserva, ve y cancela SUS citas.
 * - El administrador ve y cancela TODAS las citas.
 */
class CitaController extends Controller
{
    /**
     * Horas que se muestran en el formulario de reserva.
     * La validación real (días abiertos, pausas, días bloqueados) la hace HorarioService.
     */
    private const HORAS = ['09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];

    /**
     * Lista de citas.
     */
    public function index(): View
    {
        $consulta = Cita::with(['servicios', 'usuario'])
            ->orderBy('fecha')
            ->orderBy('hora');

        // El cliente solo ve sus citas; el administrador ve todas
        if (auth()->user()->role !== 'admin') {
            $consulta->where('usuarioId', auth()->id());
        }

        return view('citas.index', ['citas' => $consulta->get()]);
    }

    /**
     * Formulario para reservar. Si viene ?servicio=ID, ese servicio ya aparece marcado.
     */
    public function create(Request $request): View
    {
        $id = $request->integer('servicio');

        return view('citas.create', [
            'servicios'     => Servicio::orderBy('nombre')->get(),
            'seleccionados' => $id ? [$id] : [],
            'horas'         => self::HORAS,
        ]);
    }

    /**
     * Valida y guarda la cita con sus servicios.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'fecha'       => ['required', 'date', 'after_or_equal:today'],
            'hora'        => ['required', 'date_format:H:i'],
            'servicios'   => ['required', 'array', 'min:1'],
            'servicios.*' => ['integer', 'exists:servicios,id'],
        ], [
            'fecha.required'       => 'Elige la fecha de tu cita.',
            'fecha.date'           => 'La fecha no es válida.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'hora.required'        => 'Elige la hora de tu cita.',
            'hora.date_format'     => 'La hora no es válida.',
            'servicios.required'   => 'Elige al menos un servicio.',
            'servicios.min'        => 'Elige al menos un servicio.',
            'servicios.*.exists'   => 'Uno de los servicios elegidos ya no existe.',
        ]);

        // El horario lo define el admin (días abiertos, horas, pausas y días bloqueados)
        if (! in_array(substr($datos['hora'], 0, 5), HorarioService::disponibles($datos['fecha']), true)) {
            return back()
                ->withErrors(['hora' => 'Esa hora no está disponible (ocupada, fuera de horario o día cerrado).'])
                ->withInput();
        }

        // Respaldo: no se permiten dos citas a la misma fecha y hora
        $ocupada = Cita::whereDate('fecha', $datos['fecha'])
            ->where('hora', $datos['hora'])
            ->exists();

        if ($ocupada) {
            return back()
                ->withInput()
                ->withErrors(['hora' => 'Esa hora ya está reservada. Elige otra.']);
        }

        // Se guarda la cita y sus servicios juntos (si algo falla, no se guarda nada)
        $cita = DB::transaction(function () use ($datos) {
            $cita = Cita::create([
                'fecha'     => $datos['fecha'],
                'hora'      => $datos['hora'],
                'usuarioId' => auth()->id(),
            ]);

            $cita->servicios()->attach($datos['servicios']);

            return $cita;
        });

        // Correo de confirmación (si falla, la cita igual queda creada)
        try {
            $cita->load(['usuario', 'servicios']);
            Mail::to($cita->usuario->email)->send(new CitaConfirmada($cita));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('citas.index')
            ->with('success', 'Tu cita fue reservada correctamente.');
    }

    /**
     * Cancela una cita (solo su dueño o un administrador).
     */
    public function destroy(Cita $cita): RedirectResponse
    {
        if ((int) $cita->usuarioId !== (int) auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $cita->delete();

        return redirect()
            ->route('citas.index')
            ->with('success', 'La cita fue cancelada.');
    }
}