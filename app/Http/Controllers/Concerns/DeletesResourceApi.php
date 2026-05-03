<?php

namespace App\Http\Controllers\Concerns;

use App\Support\ApiResponse;
use App\Support\DatabaseIntegrity;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;

trait DeletesResourceApi
{
    /**
     * @param  callable():void  $delete
     */
    protected function deleteResourceApi(callable $delete): JsonResponse
    {
        try {
            $delete();

            return ApiResponse::success(null, __('messages.status_deleted'));
        } catch (QueryException $e) {
            if (! DatabaseIntegrity::isReferencedRowViolation($e)) {
                throw $e;
            }

            return ApiResponse::error(__('messages.delete_blocked_referenced'), 409);
        }
    }
}
