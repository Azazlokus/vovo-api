<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\Api;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;
use Throwable;

class HealthController extends Controller
{
    #[OA\Get(
        path: '/api/health',
        summary: 'Проверка состояния сервиса',
        tags: ['Система'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Все сервисы работают',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'ok'),
                    new OA\Property(
                        property: 'data',
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'database', type: 'string', enum: ['ok', 'fail'], example: 'ok'),
                            new OA\Property(property: 'cache', type: 'string', enum: ['ok', 'fail'], example: 'ok'),
                        ]
                    ),
                ])
            ),
            new OA\Response(response: 503, description: 'Один или несколько сервисов недоступны'),
        ]
    )]
    public function __invoke(): JsonResponse
    {
        $checks = [
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
        ];

        $allOk = ! in_array('fail', $checks, true);

        return $allOk
            ? Api::success('ok', $checks)
            : Api::serverError('degraded', $checks, 503);
    }

    private function checkDatabase(): string
    {
        try {
            DB::connection()->getPdo();

            return 'ok';
        } catch (Throwable) {
            return 'fail';
        }
    }

    private function checkCache(): string
    {
        try {
            Cache::set('health_check', true, 5);

            return Cache::get('health_check') === true ? 'ok' : 'fail';
        } catch (Throwable) {
            return 'fail';
        }
    }
}
