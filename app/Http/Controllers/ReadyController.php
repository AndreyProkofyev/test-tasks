<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Infrastructure\Health\DependencyReadinessChecker;
use Illuminate\Http\JsonResponse;

final class ReadyController extends Controller
{
    public function __construct(
        private DependencyReadinessChecker $readinessChecker,
    ) {}

    public function __invoke(): JsonResponse
    {
        $checks = $this->readinessChecker->checks();
        $ready = $this->readinessChecker->isReady();

        return response()->json(
            data: [
                'status' => $ready ? 'ready' : 'not_ready',
                'checks' => $checks,
            ],
            status: $ready ? 200 : 503,
        );
    }
}
