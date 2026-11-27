<?php

namespace App\Http\Controllers;

use App\Exports\CitasExport;
use App\Exports\ServiciosExport;
use App\Models\Cita;
use App\Models\Servicio;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Excel as TipoExcel;
use Maatwebsite\Excel\Facades\Excel;

class ReporteController extends Controller
{
    public function index()
    {
        $resumen = [
            'citas'     => Cita::count(),
            'servicios' => Servicio::count(),
            'clientes'  => User::where('role', 'cliente')->count(),
        ];

        return view('reportes.index', compact('resumen'));
    }

    public function citasPdf(Request $request)
    {
        $request->validate(['desde' => 'nullable|date', 'hasta' => 'nullable|date']);

        $citas = CitasExport::consulta($request->desde, $request->hasta)->get();
        $total = $citas->sum(fn ($c) => $c->servicios->sum('precio'));

        $pdf = Pdf::loadView('reportes.citas-pdf', [
            'titulo' => 'Reporte de citas',
            'fecha'  => now()->format('d/m/Y H:i'),
            'desde'  => $request->desde,
            'hasta'  => $request->hasta,
            'citas'  => $citas,
            'total'  => $total,
        ])->setPaper('letter', 'portrait');

        $nombre = 'reporte-citas-' . now()->format('Y-m-d') . '.pdf';

        return $request->boolean('ver') ? $pdf->stream($nombre) : $pdf->download($nombre);
    }

    public function serviciosPdf(Request $request)
    {
        $servicios = Servicio::withCount('citas')->orderBy('nombre')->get();

        $pdf = Pdf::loadView('reportes.servicios-pdf', [
            'titulo'    => 'Catálogo de servicios',
            'fecha'     => now()->format('d/m/Y H:i'),
            'servicios' => $servicios,
        ])->setPaper('letter', 'portrait');

        $nombre = 'reporte-servicios-' . now()->format('Y-m-d') . '.pdf';

        return $request->boolean('ver') ? $pdf->stream($nombre) : $pdf->download($nombre);
    }

    /** Reporte de ingresos por servicio, filtrable por fechas y servicio */
    public function ingresos(Request $request)
    {
        $request->validate([
            'desde'       => 'nullable|date',
            'hasta'       => 'nullable|date',
            'servicio_id' => 'nullable|integer|exists:servicios,id',
        ]);

        $filas = DB::table('citas_servicios')
            ->join('citas', 'citas.id', '=', 'citas_servicios.citaId')
            ->join('servicios', 'servicios.id', '=', 'citas_servicios.servicioId')
            ->when($request->filled('desde'), fn ($q) => $q->whereDate('citas.fecha', '>=', $request->desde))
            ->when($request->filled('hasta'), fn ($q) => $q->whereDate('citas.fecha', '<=', $request->hasta))
            ->when($request->filled('servicio_id'), fn ($q) => $q->where('servicios.id', $request->servicio_id))
            ->select('servicios.nombre', DB::raw('COUNT(*) as cantidad'), DB::raw('SUM(servicios.precio) as ingresos'))
            ->groupBy('servicios.id', 'servicios.nombre')
            ->orderByDesc('ingresos')
            ->get();

        $datos = [
            'filas'        => $filas,
            'totalGeneral' => (float) $filas->sum('ingresos'),
            'totalCitas'   => (int) $filas->sum('cantidad'),
            'desde'        => $request->desde,
            'hasta'        => $request->hasta,
            'servicioId'   => $request->servicio_id,
            'servicios'    => Servicio::orderBy('nombre')->get(['id', 'nombre']),
        ];

        if ($request->boolean('pdf')) {
            $pdf = Pdf::loadView('reportes.ingresos-pdf', $datos + [
                'titulo' => 'Reporte de ingresos',
                'fecha'  => now()->format('d/m/Y H:i'),
            ])->setPaper('letter', 'portrait');

            return $pdf->download('reporte-ingresos-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('reportes.ingresos', $datos);
    }

    public function exportar(Request $request, string $recurso, string $formato)
    {
        $export = $recurso === 'citas'
            ? new CitasExport($request->desde, $request->hasta)
            : new ServiciosExport();

        $nombre = $recurso . '-' . now()->format('Y-m-d') . '.' . $formato;
        $tipo = $formato === 'csv' ? TipoExcel::CSV : TipoExcel::XLSX;

        return Excel::download($export, $nombre, $tipo);
    }

    public function graficas()
    {
        $porMes = Cita::selectRaw("DATE_FORMAT(fecha, '%Y-%m') as mes, COUNT(*) as total")
            ->where('fecha', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        $porServicio = DB::table('citas_servicios')
            ->join('servicios', 'servicios.id', '=', 'citas_servicios.servicioId')
            ->select('servicios.nombre', DB::raw('COUNT(*) as total'), DB::raw('SUM(servicios.precio) as ingresos'))
            ->groupBy('servicios.id', 'servicios.nombre')
            ->orderByDesc('total')
            ->get();

        $porRol = User::select('role', DB::raw('COUNT(*) as total'))->groupBy('role')->get();

        $stats = [
            'citas'    => Cita::count(),
            'hoy'      => Cita::whereDate('fecha', today())->count(),
            'clientes' => User::where('role', 'cliente')->count(),
            'ingresos' => (float) $porServicio->sum('ingresos'),
        ];

        $datos = [
            'mesLabels'    => $porMes->pluck('mes'),
            'mesTotales'   => $porMes->pluck('total'),
            'servLabels'   => $porServicio->pluck('nombre'),
            'servTotales'  => $porServicio->pluck('total'),
            'servIngresos' => $porServicio->pluck('ingresos')->map(fn ($v) => (float) $v),
            'rolLabels'    => $porRol->pluck('role')->map(fn ($r) => ucfirst($r)),
            'rolTotales'   => $porRol->pluck('total'),
        ];

        return view('reportes.graficas', compact('stats', 'datos'));
    }
}