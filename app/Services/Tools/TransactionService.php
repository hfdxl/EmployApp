<?php

namespace App\Services\Tools;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

final class TransactionService
{
    public function handle(callable $callback): JsonResponse
    {
        try {
            return DB::transaction($callback);
        } catch (Throwable $exception) {
            Log::error($exception->getMessage(), ['exception' => $exception]);

            return response()->json(
                ['success' => false, 'message' => 'Terjadi kesalahan pada basis data. Silakan coba lagi.'],
                500,
            );
        }
    }
}
