<?php

namespace App\Http\Controllers;

use App\Mail\CitaConfirmada;
use App\Models\Cita;
use App\Services\HorarioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CitaReagendarController extends Controller
{
    /** Devuelve en JSON las horas libres de una fecha (para llenar el select) */
    public function horas(Request $request)
    {
        $request->validate([
            'fecha'   => 'required|date',
            'ignorar' => 'nullable|integer',
        ]);

        $ignorar = $request->filled('ignorar') ? (int) $request->ignorar : null;

        return response()->json(['horas' => HorarioService::disponibles($request->fecha, $ignorar)]);
    }

    public function edit(Request $request, Cita $cita)
    {
        $this->autorizar($request, $cita);
        $cita->load('servicios');

        return view('citas.reagendar', compact('cita'));
    }

    public function update(Request $request, Cita $cita)
    {
        $this->autorizar($request, $cita);

        $datos = $request->validate([
            'fecha' => 'required|date|after_or_equal:today',
            'hora'  => 'required|date_format:H:i',
        ], [
            'fecha.required'       => 'Elige una fecha.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'hora.required'        => 'Elige una hora.',
            'hora.date_format'     => 'La hora no tiene un formato válido.',
        ]);

        if (! in_array($datos['hora'], HorarioService::disponibles($datos['fecha'], $cita->id), true)) {
            return back()
                ->withErrors(['hora' => 'Esa hora no está disponible (ocupada, fuera de horario o día cerrado). Elige otra.'])
                ->withInput();
        }

        $cita->fecha = $datos['fecha'];
        $cita->hora = $datos['hora'];
        $cita->save();

        try {
            $cita->load(['usuario', 'servicios']);
            Mail::to($cita->usuario->email)->send(new CitaConfirmada($cita, 'Tu cita fue reagendada'));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('citas.index')->with('success', 'Cita reagendada correctamente.');
    }

    /** Solo el dueño de la cita o un administrador */
    private function autorizar(Request $request, Cita $cita): void
    {
        $user = $request->user();

        abort_unless($user->role === 'admin' || (int) $cita->usuarioId === (int) $user->id, 403);
    }
}