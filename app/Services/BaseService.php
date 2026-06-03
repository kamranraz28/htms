<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

abstract class BaseService
{
    protected function success($data = null, string $message = 'Operation successful', int $code = 200): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data'    => $data,
            'code'    => $code,
        ];
    }

    protected function error(string $message = 'Operation failed', $data = null, int $code = 500): array
    {
        return [
            'success' => false,
            'message' => $message,
            'data'    => $data,
            'code'    => $code,
        ];
    }

    protected function tryCatch(callable $callback, string $errorMessage = 'An error occurred')
    {
        try {
            DB::beginTransaction();
            $result = $callback();
            DB::commit();
            return $result;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($errorMessage . ': ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->error($errorMessage . ': ' . $e->getMessage());
        }
    }
}
