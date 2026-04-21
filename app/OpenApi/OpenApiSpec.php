<?php

declare(strict_types=1);

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'VOVO API',
    description: 'REST API маркетплейса VOVO',
)]
#[OA\Server(url: '/', description: 'Локальный сервер')]
#[OA\Schema(
    schema: 'Product',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'iPhone 15 Pro'),
        new OA\Property(property: 'price', type: 'string', example: '99999.00'),
        new OA\Property(property: 'category_id', type: 'integer', example: 2),
        new OA\Property(property: 'category_name', type: 'string', nullable: true, example: 'Электроника'),
        new OA\Property(property: 'in_stock', type: 'boolean', example: true),
        new OA\Property(property: 'rating', type: 'number', format: 'float', example: 4.8),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-04-21T10:00:00Z'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-04-21T10:00:00Z'),
    ]
)]
class OpenApiSpec {}
