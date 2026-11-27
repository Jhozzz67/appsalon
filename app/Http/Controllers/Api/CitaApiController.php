<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\CitaConfirmada;
use App\Models\Cita;
use App\Services\HorarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use OpenApi\Attributes as OA;

class CitaApiController extends Controller
{
    #[OA\Get(
        path: '/citas',
        summary: 'Listar citas',
        description: 'El administrador ve todas; el cliente solo las suyas.',
        tags: ['Citas'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Lista de citas'),
            new OA\Response(response: 401, description: 'No autenticado'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $citas = Cita::with(['usuario', 'servicios'])
            ->when($user->role !== 'admin', fn ($q) => $q->where('usuarioId', $user->id))
            ->orderBy('fecha')->orderBy('hora')
            ->get();

        return $this->responder(true, 'Citas obtenidas', $citas->map(fn ($c) => $this->formato($c)), 200, ['total' => $citas->count()]);
    }

    #[OA\Get(
        path: '/citas/{id}',
        summary: 'Ver una cita',
        tags: ['Citas'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Cita encontrada'),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 404, description: 'No encontrada'),
        ]
    )]
    public function show(Request $request, int $id): JsonResponse
    {
        $cita = $this->buscar($request, $id);

        if (! $cita) {
            return $this->responder(false, 'Cita no encontrada', null, 404);
        }

        return $this->responder(true, 'Cita encontrada', $this->formato($cita));
    }

    #[OA\Post(
        path: '/citas',
        summary: 'Crear cita',
        description: 'Reserva una cita con uno o varios servicios. Envía correo de confirmación.',
        tags: ['Citas'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['fecha', 'hora', 'servicios'],
                properties: [
                    new OA\Property(property: 'fecha', type: 'string', format: 'date', example: '2026-12-10'),
                    new OA\Property(property: 'hora', type: 'string', example: '10:00'),
                    new OA\Property(property: 'servicios', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 3]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Cita creada'),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 409, description: 'Horario ocupado'),
            new OA\Response(response: 422, description: 'Error de validación'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
                $datos = $request->validate([
            'fecha'       => 'required|date|after_or_equal:today',
            'hora'        => 'required|date_format:H:i',
            'servicios'   => 'required|array|min:1',
            'servicios.*' => 'integer|distinct|exists:servicios,id',
        ]);

        if (! in_array($datos['hora'], HorarioService::disponibles($datos['fecha']), true)) {
            return $this->responder(false, 'Ese horario no está disponible (ocupado, fuera de horario o día cerrado)', null, 409);
        }

        $cita = DB::transaction(function () use ($request, $datos) {
            $cita = new Cita();
            $cita->fecha = $datos['fecha'];
            $cita->hora = $datos['hora'];
            $cita->usuarioId = $request->user()->id;
            $cita->save();
            $cita->servicios()->sync($datos['servicios']);

            return $cita;
        });

        $cita->load(['usuario', 'servicios']);

        try {
            Mail::to($cita->usuario->email)->send(new CitaConfirmada($cita));
        } catch (\Throwable $e) {
            report($e); // si el correo falla, la cita igual queda creada
        }

        return $this->responder(true, 'Cita creada exitosamente', $this->formato($cita), 201);
    }

    #[OA\Delete(
        path: '/citas/{id}',
        summary: 'Cancelar cita',
        description: 'Solo el dueño de la cita o un administrador.',
        tags: ['Citas'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Cita cancelada'),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 404, description: 'No encontrada'),
        ]
    )]
    public function destroy(Request $request, int $id): JsonResponse
    {
        $cita = $this->buscar($request, $id);

        if (! $cita) {
            return $this->responder(false, 'Cita no encontrada', null, 404);
        }

        $cita->delete();

        return $this->responder(true, 'Cita cancelada exitosamente');
    }

    /** Busca la cita respetando que un cliente solo ve las suyas */
    private function buscar(Request $request, int $id): ?Cita
    {
        $user = $request->user();

        return Cita::with(['usuario', 'servicios'])
            ->when($user->role !== 'admin', fn ($q) => $q->where('usuarioId', $user->id))
            ->find($id);
    }

    private function formato(Cita $cita): array
    {
        return [
            'id'        => $cita->id,
            'fecha'     => \Carbon\Carbon::parse($cita->fecha)->toDateString(),
            'hora'      => substr($cita->hora, 0, 5),
            'cliente'   => $cita->usuario->name ?? null,
            'servicios' => $cita->servicios->map(fn ($s) => ['id' => $s->id, 'nombre' => $s->nombre, 'precio' => (float) $s->precio])->values(),
            'total'     => (float) $cita->servicios->sum('precio'),
        ];
    }

    private function responder(bool $ok, string $mensaje, $data = null, int $codigo = 200, array $extra = []): JsonResponse
    {
        return response()->json(array_merge(['success' => $ok, 'message' => $mensaje, 'data' => $data], $extra), $codigo);
    }
}