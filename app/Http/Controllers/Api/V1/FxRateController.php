<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateFxRateRequest;
use App\Services\FxRateService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FxRateController extends Controller
{
    public function __construct(
        private readonly FxRateService $fxRates,
    ) {
        $this->middleware('auth:sanctum');
    }

    public function show(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('deposits.view'), 403);

        return ApiResponse::success([
            'idr_per_usd' => $this->fxRates->currentIdrPerUsd(),
        ]);
    }

    public function store(UpdateFxRateRequest $request): JsonResponse
    {
        $idrPerUsd = (string) $request->validated('idr_per_usd');

        $row = DB::transaction(function () use ($idrPerUsd, $request) {
            return $this->fxRates->updateRate($idrPerUsd, $request->user());
        });

        return ApiResponse::success([
            'idr_per_usd' => (string) $row->idr_per_usd,
            'updated_at' => $row->updated_at?->toIso8601String(),
        ], __('deposits.fx_rate_updated'));
    }
}
