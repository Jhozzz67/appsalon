<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Ingrese el token Bearer generado al iniciar sesión'
)]
abstract class Controller
{
    //
}