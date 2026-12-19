<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Throwable;

class HealthController extends Controller
{
    /**
     * Report application, database, and Redis health.
     */
    public function __invoke(): JsonResponse
    {
        $database = $this->probe(fn () => DB::select('select 1'));
        $redis = $this->probe(fn () => Redis::connection()->ping());
        $healthy = $database['ok'] && $redis['ok'];

        return response()->json([
            'status' => $healthy ? 'ok' : 'degraded',
            'checks' => [
                'app' => ['ok' => true],
                'database' => $database,
                'redis' => $redis,
            ],
        ], $healthy ? 200 : 503);
    }

    /**
     * @param  callable(): mixed  $callback
     * @return array{ok: bool}
     */
    private function probe(callable $callback): array
    {
        try {
            $callback();

            return ['ok' => true];
        } catch (Throwable) {
            return ['ok' => false];
        }
    }
}
