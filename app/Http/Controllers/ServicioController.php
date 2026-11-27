<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD de servicios del salón.
 * - Ver el catálogo (index): cualquier usuario con sesión iniciada.
 * - Crear, editar y eliminar: solo administradores (middleware role:admin).
 */
class ServicioController extends Controller
{
    public function index(): View
    {
        $servicios = Servicio::orderBy('nombre')->get();

        return view('servicios.index', [
            'servicios' => $servicios,
            'total'     => $servicios->count(),
        ]);
    }

    public function create(): View
    {
        return view('servicios.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarDatos($request);

        Servicio::create($datos);

        return redirect()
            ->route('servicios.index')
            ->with('success', 'Servicio creado correctamente.');
    }

    public function edit(Servicio $servicio): View
    {
        return view('servicios.edit', ['servicio' => $servicio]);
    }

    public function update(Request $request, Servicio $servicio): RedirectResponse
    {
        $datos = $this->validarDatos($request, $servicio->id);

        $servicio->update($datos);

        return redirect()
            ->route('servicios.index')
            ->with('success', 'Servicio actualizado correctamente.');
    }

    /**
     * Elimina un servicio. Si ya fue reservado en una cita, la base de datos
     * no lo permite (llave foránea) y se muestra un mensaje de error.
     */
    public function destroy(Servicio $servicio): RedirectResponse
    {
        try {
            $servicio->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('servicios.index')
                ->with('error', 'No se puede eliminar "' . $servicio->nombre . '" porque ya está reservado en alguna cita.');
        }

        return redirect()
            ->route('servicios.index')
            ->with('success', 'Servicio eliminado correctamente.');
    }

    /**
     * API: GET /api/servicios (JSON)
     */
    public function apiIndex(): JsonResponse
    {
        return response()->json([
            'data' => Servicio::orderBy('nombre')->get(),
        ]);
    }

    /**
     * Reglas de validación compartidas por store() y update().
     */
    private function validarDatos(Request $request, ?int $ignorarId = null): array
    {
        $datos = $request->validate([
            'nombre'   => [
                'required',
                'string',
                'max:255',
                Rule::unique('servicios', 'nombre')->ignore($ignorarId),
            ],
            'precio'   => ['required', 'numeric', 'min:0', 'max:99999999'],
            'duracion' => ['nullable', 'integer', 'min:5', 'max:480'],
        ], [
            'nombre.required'  => 'El nombre del servicio es obligatorio.',
            'nombre.max'       => 'El nombre no puede tener más de 255 caracteres.',
            'nombre.unique'    => 'Ya existe un servicio con ese nombre.',
            'precio.required'  => 'El precio es obligatorio.',
            'precio.numeric'   => 'El precio debe ser un número.',
            'precio.min'       => 'El precio no puede ser negativo.',
            'precio.max'       => 'El precio es demasiado alto.',
            'duracion.integer' => 'La duración debe ser un número entero de minutos.',
            'duracion.min'     => 'La duración mínima es de 5 minutos.',
            'duracion.max'     => 'La duración máxima es de 480 minutos (8 horas).',
        ]);

        // Si la tabla no tiene la columna `duracion`, se descarta ese dato
        if (! Schema::hasColumn('servicios', 'duracion')) {
            unset($datos['duracion']);
        }

        return $datos;
    }
}