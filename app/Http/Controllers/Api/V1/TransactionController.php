<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\DeletesResourceApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use App\Services\TransactionAmountService;
use App\Services\TransactionFundingValidator;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function __construct(
        private readonly TransactionAmountService $amounts,
        private readonly TransactionFundingValidator $funding,
    ) {
        $this->authorizeResource(Transaction::class, 'transaction');
    }

    public function index(): JsonResponse
    {
        $rows = Transaction::query()->with(['vendor', 'subscription'])->orderByDesc('id')->paginate(15);

        return ApiResponse::success(TransactionResource::collection($rows)->resolve(request()));
    }

    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $transaction = DB::transaction(function () use ($request) {
            $data = $request->transactionPayload();
            $row = new Transaction($data);
            $this->amounts->apply($row);
            $this->funding->assertCanCreate($row);
            $row->save();

            return $row;
        });

        return ApiResponse::success((new TransactionResource($transaction))->resolve($request), __('messages.status_saved'), 201);
    }

    public function show(Transaction $transaction): JsonResponse
    {
        return ApiResponse::success((new TransactionResource($transaction))->resolve(request()));
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): JsonResponse
    {
        $previousAmountIdr = (string) $transaction->amount_idr;

        DB::transaction(function () use ($request, $transaction, $previousAmountIdr) {
            $data = $request->transactionPayload();
            $transaction->fill($data);
            $this->amounts->apply($transaction);
            $this->funding->assertCanUpdate($transaction, $previousAmountIdr);
            $transaction->save();
        });

        return ApiResponse::success((new TransactionResource($transaction->fresh()))->resolve($request), __('messages.status_saved'));
    }

    public function destroy(Transaction $transaction): JsonResponse
    {
        return $this->deleteResourceApi(
            fn () => DB::transaction(static fn () => $transaction->delete()),
        );
    }
}
