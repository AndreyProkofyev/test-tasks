<?php

declare(strict_types=1);

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(version: '1.0.0', description: 'Bulk SMS/Email notifications and subscriber delivery history (TZ 132849981).', title: 'Notification Service API')]
#[OA\Server(
    url: 'http://localhost:8081/api',
    description: 'Local Docker (nginx :8081)',
)]
#[OA\Tag(name: 'Notifications', description: 'Bulk send and subscriber history')]
class OpenApiSpecification {}
