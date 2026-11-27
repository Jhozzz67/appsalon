<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Panel de cada usuario.
 * - Administrador: estadísticas del salón.
 * - Cliente: sus próximas citas.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $esAdmin = auth()->user()->role === 'admin';

        if ($esAdmin) {
            $stats = [
                'citasHoy'  => Cita::whereDate('fecha', today())->count(),
                'citas'     => Cita::count(),
                'clientes'  => User::where('role', '!=', 'admin')->count(),
                'servicios' => Servicio::count(),
                // Suma de los precios de todos los servicios reservados
                'ingresos'  => (float) DB::table('citas_servicios')
                    ->join('servicios', 'servicios.id', '=', 'citas_servicios.servicioId')
                    ->sum('servicios.precio'),
            ];

            $proximas = Cita::with(['usuario', 'servicios'])
                ->whereDate('fecha', '>=', today())
                ->orderBy('fecha')->orderBy('hora')
                ->limit(5)->get();

            $masPedidos = Servicio::withCount('citas')
                ->orderByDesc('citas_count')
                ->limit(5)->get();
        } else {
            $stats = [];
            $masPedidos = collect();

            $proximas = Cita::with('servicios')
                ->where('usuarioId', auth()->id())
                ->whereDate('fecha', '>=', today())
                ->orderBy('fecha')->orderBy('hora')
                ->limit(5)->get();
        }

        return view('dashboard', [
            'esAdmin'    => $esAdmin,
            'stats'      => $stats,
            'proximas'   => $proximas,
            'masPedidos' => $masPedidos,
        ]);
    }
}