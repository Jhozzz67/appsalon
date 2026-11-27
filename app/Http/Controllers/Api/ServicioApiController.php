<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'API de AppSalon',
    version: '1.0.0',
    description: 'API RESTful para consultar y administrar los servicios de la peluquería AppSalon',
    contact: new OA\Contact(name: 'Equipo AppSalon')
)]
#[OA\Server(url: L5_SWAGGER_CONST_HOST, description: 'Servidor local de desarrollo')]
#[OA\Schema(
    schema: 'Servicio',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'nombre', type: 'string', example: 'Corte de cabello'),
        new OA\Property(property: 'precio', type: 'number', format: 'float', example: 25000),
        new OA\Property(property: 'duracion', type: 'integer', nullable: true, example: 45),
    ]
)]
class ServicioApiController extends Controller
{
    /** Respuesta JSON con formato uniforme: success, message y (opcional) data. */
    private function responder(bool $ok, string $mensaje, mixed $data = null, int $codigo = 200, array $extra = []): JsonResponse
    {
        $cuerpo = ['success' => $ok, 'message' => $mensaje];

        if ($data !== null) {
            $cuerpo['data'] = $data;
        }

        return response()->json($cuerpo + $extra, $codigo);
    }

    #[OA\Get(
        path: '/servicios',
        summary: 'Obtener lista de servicios',
        description: 'Retorna todos los servicios del catálogo de la peluquería',
        operationId: 'getServiciosList',
        tags: ['Servicios'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de servicios obtenida exitosamente',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Servicios obtenidos exitosamente'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Servicio')),
                        new OA\Property(property: 'total', type: 'integer', example: 8),
                    ]
                )
            ),
        ]
    )]
    public function index(): JsonResponse
    {
        $servicios = Servicio::orderBy('nombre')->get();

        return $this->responder(true, 'Servicios obtenidos exitosamente', $servicios, 200, [
            'total' => $servicios->count(),
        ]);
    }

    #[OA\Get(
        path: '/servicios/{id}',
        summary: 'Obtener un servicio específico',
        description: 'Retorna los detalles de un servicio por su ID',
        operationId: 'getServicioById',
        tags: ['Servicios'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', description: 'ID del servicio', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Servicio encontrado',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Servicio encontrado'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Servicio'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Servicio no encontrado'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $servicio = Servicio::find($id);

        if (! $servicio) {
            return $this->responder(false, 'Servicio no encontrado', null, 404);
        }

        return $this->responder(true, 'Servicio encontrado', $servicio);
    }

       #[OA\Post(
        path: '/servicios',
        summary: 'Crear servicio',
        tags: ['Servicios'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Datos del servicio a crear',
            content: new OA\JsonContent(
                required: ['nombre', 'precio'],
                properties: [
                    new OA\Property(property: 'nombre', type: 'string', example: 'Tinte completo'),
                    new OA\Property(property: 'precio', type: 'number', example: 80000),
                    new OA\Property(property: 'duracion', type: 'integer', example: 90),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Servicio creado'),
            new OA\Response(response: 422, description: 'Error de validación'),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 403, description: 'Solo administradores'),
        ]
    )] 
    public function store(Request $request): JsonResponse
    {
        $validador = Validator::make($request->all(), [
            'nombre'   => 'required|string|max:255',
            'precio'   => 'required|numeric|min:0',
            'duracion' => 'nullable|integer|min:1',
        ]);

        if ($validador->fails()) {
            return $this->responder(false, 'Errores de validación', null, 422, ['errors' => $validador->errors()]);
        }

        $servicio = Servicio::create($request->only(['nombre', 'precio', 'duracion']));

        return $this->responder(true, 'Servicio creado exitosamente', $servicio, 201);
    }

    #[OA\Put(
        path: '/servicios/{id}',
        summary: 'Actualizar un servicio',
        description: 'Actualiza los datos de un servicio existente',
        operationId: 'updateServicio',
        tags: ['Servicios'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', description: 'ID del servicio a actualizar', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Datos a actualizar (puedes enviar solo los que cambian)',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'nombre', type: 'string', example: 'Corte clásico'),
                    new OA\Property(property: 'precio', type: 'number', example: 30000),
                    new OA\Property(property: 'duracion', type: 'integer', example: 40),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Servicio actualizado exitosamente',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Servicio actualizado exitosamente'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Servicio'),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 404, description: 'Servicio no encontrado'),
            new OA\Response(response: 422, description: 'Error de validación'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $servicio = Servicio::find($id);

        if (! $servicio) {
            return $this->responder(false, 'Servicio no encontrado', null, 404);
        }

        $validador = Validator::make($request->all(), [
            'nombre'   => 'sometimes|required|string|max:255',
            'precio'   => 'sometimes|required|numeric|min:0',
            'duracion' => 'nullable|integer|min:1',
        ]);

        if ($validador->fails()) {
            return $this->responder(false, 'Errores de validación', null, 422, ['errors' => $validador->errors()]);
        }

        $servicio->update($request->only(['nombre', 'precio', 'duracion']));

        return $this->responder(true, 'Servicio actualizado exitosamente', $servicio);
    }

    #[OA\Delete(
        path: '/servicios/{id}',
        summary: 'Eliminar un servicio',
        description: 'Elimina un servicio del catálogo. Si ya tiene citas, no se puede eliminar.',
        operationId: 'deleteServicio',
        tags: ['Servicios'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', description: 'ID del servicio a eliminar', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Servicio eliminado exitosamente'),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 404, description: 'Servicio no encontrado'),
            new OA\Response(response: 409, description: 'El servicio tiene citas y no se puede eliminar'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $servicio = Servicio::find($id);

        if (! $servicio) {
            return $this->responder(false, 'Servicio no encontrado', null, 404);
        }

        if ($servicio->citas()->exists()) {
            return $this->responder(false, 'No se puede eliminar: el servicio ya tiene citas reservadas', null, 409);
        }

        $servicio->delete();

        return $this->responder(true, 'Servicio eliminado exitosamente');
    }
}