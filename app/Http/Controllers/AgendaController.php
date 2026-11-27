<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'vista' => 'nullable|in:dia,semana',
            'fecha' => 'nullable|date',
        ]);

        $vista = $request->query('vista') === 'semana' ? 'semana' : 'dia';
        $base = Carbon::parse($request->query('fecha', today()->toDateString()));

        $inicio = $vista === 'semana' ? $base->copy()->startOfWeek() : $base->copy()->startOfDay();
        $fin = $vista === 'semana' ? $base->copy()->endOfWeek() : $base->copy()->endOfDay();

        $citas = Cita::with(['usuario', 'servicios'])
            ->whereDate('fecha', '>=', $inicio->toDateString())
            ->whereDate('fecha', '<=', $fin->toDateString())
            ->orderBy('fecha')->orderBy('hora')
            ->get()
            ->groupBy(fn ($c) => Carbon::parse($c->fecha)->toDateString());

        $dias = [];
        for ($d = $inicio->copy(); $d->lte($fin); $d->addDay()) {
            $dias[] = $d->copy();
        }

        $paso = $vista === 'semana' ? 7 : 1;

        return view('agenda.index', [
            'vista'     => $vista,
            'fechaBase' => $base->toDateString(),
            'anterior'  => $base->copy()->subDays($paso)->toDateString(),
            'siguiente' => $base->copy()->addDays($paso)->toDateString(),
            'dias'      => $dias,
            'citas'     => $citas,
        ]);
    }
}