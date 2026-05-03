<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use App\Models\Vendor;
use App\Support\CatalogOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Vendor::class, 'vendor');
    }

    public function index(): View
    {
        $vendors = Vendor::query()->orderBy('name')->paginate(15);

        return view('vendors.index', compact('vendors'));
    }

    public function create(): View
    {
        $vendorTypeOptions = app(CatalogOptions::class)->vendorTypes();

        return view('vendors.create', compact('vendorTypeOptions'));
    }

    public function store(StoreVendorRequest $request): RedirectResponse
    {
        Vendor::query()->create($request->validated());

        return redirect()->route('vendors.index')->with('status', __('messages.status_saved'));
    }

    public function show(Vendor $vendor): View
    {
        $vendor->load(['accounts', 'services', 'subscriptions']);

        return view('vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor): View
    {
        $vendorTypeOptions = app(CatalogOptions::class)->vendorTypes();

        return view('vendors.edit', compact('vendor', 'vendorTypeOptions'));
    }

    public function update(UpdateVendorRequest $request, Vendor $vendor): RedirectResponse
    {
        $vendor->update($request->validated());

        return redirect()->route('vendors.index')->with('status', __('messages.status_saved'));
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        return $this->deleteResourceAndRedirect(fn () => $vendor->delete(), 'vendors.index');
    }
}
