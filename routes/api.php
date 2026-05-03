<?php

use App\Http\Controllers\Api\V1\AccountController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DepositBalanceController;
use App\Http\Controllers\Api\V1\FxRateController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\SubscriptionController;
use App\Http\Controllers\Api\V1\TransactionController;
use App\Http\Controllers\Api\V1\VendorController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::apiResource('vendors', VendorController::class);
        Route::apiResource('accounts', AccountController::class);
        Route::apiResource('services', ServiceController::class);
        Route::apiResource('subscriptions', SubscriptionController::class);
        Route::apiResource('transactions', TransactionController::class);

        Route::get('deposit-balance', [DepositBalanceController::class, 'show']);
        Route::get('fx-rate', [FxRateController::class, 'show']);
        Route::post('fx-rate', [FxRateController::class, 'store']);
    });
});
