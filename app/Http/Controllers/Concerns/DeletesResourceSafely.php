<?php

namespace App\Http\Controllers\Concerns;

use App\Support\DatabaseIntegrity;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

trait DeletesResourceSafely
{
    /**
     * @param  callable():void  $delete
     * @param  array<string, mixed>  $routeParameters
     */
    protected function deleteResourceAndRedirect(
        callable $delete,
        string $route,
        array $routeParameters = [],
    ): RedirectResponse {
        try {
            $delete();

            return redirect()->route($route, $routeParameters)->with('status', __('messages.status_deleted'));
        } catch (QueryException $e) {
            if (! DatabaseIntegrity::isReferencedRowViolation($e)) {
                throw $e;
            }

            return redirect()->route($route, $routeParameters)->with('warning', __('messages.delete_blocked_referenced'));
        }
    }
}
