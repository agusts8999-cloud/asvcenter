<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\DeletesResourceApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use App\Http\Resources\VendorResource;
use App\Models\Vendor;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class VendorController extends Controller
{
    use DeletesResourceApi;

    public function __construct()
    {
        $this->authorizeResource(Vendor::class, 'vendor');
    }

    public function index(): JsonResponse
    {
        $vendors = Vendor::query()->orderBy('name')->paginate(15);

        return ApiResponse::success(
            VendorResource::collection($vendors)->resolve(request())
        );
    }

    public function store(StoreVendorRequest $request): JsonResponse
    {
        $vendor = Vendor::query()->create($request->validated());

        return ApiResponse::success(
            (new VendorResource($vendor))->resolve($request),
            __('messages.status_saved'),
            201
        );
    }

    public function show(Vendor $vendor): JsonResponse
    {
        return ApiResponse::success((new VendorResource($vendor))->resolve(request()));
    }

    public function update(UpdateVendorRequest $request, Vendor $vendor): JsonResponse
    {
        $vendor->update($request->validated());

        return ApiResponse::success((new VendorResource($vendor))->resolve(request()), __('messages.status_saved'));
    }

    public function destroy(Vendor $vendor): JsonResponse
    {
        return $this->deleteResourceApi(fn () => $vendor->delete());
    }
}
