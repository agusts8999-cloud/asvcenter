<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\DeletesResourceApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use App\Http\Resources\SubscriptionResource;
use App\Models\Subscription;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Subscription::class, 'subscription');
    }

    public function index(): JsonResponse
    {
        $rows = Subscription::query()->with(['vendor', 'service'])->orderBy('next_due_date')->paginate(15);

        return ApiResponse::success(SubscriptionResource::collection($rows)->resolve(request()));
    }

    public function store(StoreSubscriptionRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['auto_renew'] = $request->boolean('auto_renew');
        $subscription = Subscription::query()->create($data);

        return ApiResponse::success((new SubscriptionResource($subscription))->resolve($request), __('messages.status_saved'), 201);
    }

    public function show(Subscription $subscription): JsonResponse
    {
        return ApiResponse::success((new SubscriptionResource($subscription))->resolve(request()));
    }

    public function update(UpdateSubscriptionRequest $request, Subscription $subscription): JsonResponse
    {
        $data = $request->validated();
        $data['auto_renew'] = $request->boolean('auto_renew');
        $subscription->update($data);

        return ApiResponse::success((new SubscriptionResource($subscription))->resolve($request), __('messages.status_saved'));
    }

    public function destroy(Subscription $subscription): JsonResponse
    {
        return $this->deleteResourceApi(fn () => $subscription->delete());
    }
}
