<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\DeletesResourceApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Service::class, 'service');
    }

    public function index(): JsonResponse
    {
        $rows = Service::query()->with(['vendor', 'account'])->orderByDesc('id')->paginate(15);

        return ApiResponse::success(ServiceResource::collection($rows)->resolve(request()));
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = Service::query()->create($request->validated());

        return ApiResponse::success((new ServiceResource($service))->resolve($request), __('messages.status_saved'), 201);
    }

    public function show(Service $service): JsonResponse
    {
        return ApiResponse::success((new ServiceResource($service))->resolve(request()));
    }

    public function update(UpdateServiceRequest $request, Service $service): JsonResponse
    {
        $service->update($request->validated());

        return ApiResponse::success((new ServiceResource($service))->resolve(request()), __('messages.status_saved'));
    }

    public function destroy(Service $service): JsonResponse
    {
        return $this->deleteResourceApi(fn () => $service->delete());
    }
}
