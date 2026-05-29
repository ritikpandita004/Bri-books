<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Bri-Books API',
    description: 'Mini backend API with JWT authentication and Books CRUD (search, pagination, validation, soft delete).'
)]
#[OA\Server(
    url: L5_SWAGGER_CONST_HOST,
    description: 'API server (set L5_SWAGGER_CONST_HOST in .env)'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Enter JWT token from POST /auth/login'
)]
#[OA\Tag(name: 'Authentication', description: 'User registration, login, and profile')]
#[OA\Tag(name: 'Books', description: 'Books CRUD (JWT protected)')]
class OpenApiInfo
{
}
