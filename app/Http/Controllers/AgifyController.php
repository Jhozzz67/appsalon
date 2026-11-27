<?php

namespace App\Http\Controllers;

use App\Services\AgifyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class AgifyController extends Controller
{
    public function __construct(protected AgifyService $agifyService)
    {
    }

    /** Formulario del predictor de edad. */
    public function index()
    {
        return view('agify.index');
    }

    /** Procesa el formulario y muestra el resultado. */
    public function predict(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:50',
        ], [
            'name.required' => 'Escribe un nombre.',
            'name.min'      => 'El nombre debe tener al menos 2 letras.',
            'name.max'      => 'El nombre no puede pasar de 50 letras.',
        ]);

        $name = $request->input('name');
        $result = $this->agifyService->predictAge($name);

        return view('agify.result', compact('result', 'name'));
    }

    #[OA\Post(
        path: '/agify/predict',
        summary: 'Predecir edad por nombre',
        description: 'Consume la API de Agify.io para predecir la edad probable a partir de un nombre',
        operationId: 'predictAge',
        security: [['bearerAuth' => []]],
        tags: ['Agify - Servicios Externos'],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Nombre para predecir la edad',
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Carlos', description: 'Nombre de la persona'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Predicción exitosa',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'name', type: 'string', example: 'carlos'),
                        new OA\Property(property: 'age', type: 'integer', example: 62),
                        new OA\Property(property: 'count', type: 'integer', example: 139031),
                        new OA\Property(property: 'country_id', type: 'string', example: null, nullable: true),
                    ]
                )
            ),
        new OA\Response(response: 401, description: 'No autenticado'),        ]
    )]
    public function apiPredict(Request $request): JsonResponse
    {
        $validador = Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:50',
        ]);

        if ($validador->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors'  => $validador->errors(),
            ], 422);
        }

        return response()->json($this->agifyService->predictAge($request->input('name')));
    }
}