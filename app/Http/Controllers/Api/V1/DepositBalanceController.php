<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\DepositBalanceService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DepositBalanceController extends Controller
{
    public function __construct(
        private readonly DepositBalanceService $balance,
    ) {
        $this->middleware('auth:sanctum');
    }

    public function show(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('deposits.view'), 403);

        return ApiResponse::success([
            'available_idr' => $this->balance->availableIdr(),
            'total_deposited_idr' => $this->balance->totalDepositedIdr(),
            'total_spent_idr' => $this->balance->totalSpentIdr(),
        ]);
    }
}
