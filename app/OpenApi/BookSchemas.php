<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Book',
    required: ['title', 'author', 'cover_image', 'price', 'published_date'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', example: 'Atomic Habits'),
        new OA\Property(property: 'author', type: 'string', example: 'James Clear'),
        new OA\Property(property: 'cover_image', type: 'string', format: 'uri', example: 'https://example.com/atomic-habits.jpg'),
        new OA\Property(property: 'price', type: 'number', format: 'float', example: 499.99),
        new OA\Property(property: 'published_date', type: 'string', format: 'date', example: '2018-10-16'),
        new OA\Property(property: '_deleted', type: 'boolean', example: false),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ]
)]
#[OA\Schema(
    schema: 'BookInput',
    required: ['title', 'author', 'cover_image', 'price', 'published_date'],
    properties: [
        new OA\Property(property: 'title', type: 'string', example: 'Atomic Habits'),
        new OA\Property(property: 'author', type: 'string', example: 'James Clear'),
        new OA\Property(property: 'cover_image', type: 'string', format: 'uri', example: 'https://example.com/atomic-habits.jpg'),
        new OA\Property(property: 'price', type: 'number', format: 'float', example: 499.99),
        new OA\Property(property: 'published_date', type: 'string', format: 'date', example: '2018-10-16'),
    ]
)]
class BookSchemas
{
}
