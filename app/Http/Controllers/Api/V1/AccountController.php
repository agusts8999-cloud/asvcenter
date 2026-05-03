<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\DeletesResourceApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use App\Http\Resources\AccountResource;
use App\Models\Account;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Account::class, 'account');
    }

    public function index(): JsonResponse
    {
        $rows = Account::query()->with('vendor')->orderByDesc('id')->paginate(15);

        return ApiResponse::success(AccountResource::collection($rows)->resolve(request()));
    }

    public function store(StoreAccountRequest $request): JsonResponse
    {
        $data = $request->validated();
        if (($data['api_key'] ?? '') === '') {
            $data['api_key'] = null;
        }
        $account = Account::query()->create($data);

        return ApiResponse::success((new AccountResource($account))->resolve($request), __('messages.status_saved'), 201);
    }

    public function show(Account $account): JsonResponse
    {
        return ApiResponse::success((new AccountResource($account))->resolve(request()));
    }

    public function update(UpdateAccountRequest $request, Account $account): JsonResponse
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        if (array_key_exists('api_key', $data) && $data['api_key'] === '') {
            $data['api_key'] = null;
        }
        $account->update($data);

        return ApiResponse::success((new AccountResource($account))->resolve(request()), __('messages.status_saved'));
    }

    public function destroy(Account $account): JsonResponse
    {
        return $this->deleteResourceApi(fn () => $account->delete());
    }
}
