<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TokenController extends Controller
{
    #[OA\Get(
        path: '/tokens',
        summary: 'Listar mis tokens activos',
        tags: ['Gestión de Tokens'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Lista de tokens'),
            new OA\Response(response: 401, description: 'No autenticado'),
        ]
    )]
    public function index(Request $request)
    {
        $tokens = $request->user()->tokens->map(fn ($t) => [
            'id' => $t->id,
            'name' => $t->name,
            'last_used_at' => $t->last_used_at,
            'created_at' => $t->created_at,
        ]);

        return response()->json(['success' => true, 'data' => $tokens, 'total' => $tokens->count()]);
    }

    #[OA\Delete(
        path: '/tokens/{id}',
        summary: 'Revocar un token',
        tags: ['Gestión de Tokens'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Token revocado'),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 404, description: 'Token no encontrado'),
        ]
    )]
    public function destroy(Request $request, $id)
    {
        $token = $request->user()->tokens()->where('id', $id)->first();

        if (! $token) {
            return response()->json(['success' => false, 'message' => 'Token no encontrado'], 404);
        }

        $token->delete();

        return response()->json(['success' => true, 'message' => 'Token revocado exitosamente']);
    }
}