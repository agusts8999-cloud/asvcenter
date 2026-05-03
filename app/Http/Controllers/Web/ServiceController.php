<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Account;
use App\Models\Service;
use App\Models\Vendor;
use App\Support\CatalogOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Service::class, 'service');
    }

    public function index(): View
    {
        $services = Service::query()->with(['vendor', 'account'])->orderByDesc('id')->paginate(15);

        return view('services.index', compact('services'));
    }

    public function create(): View
    {
        $vendors = Vendor::query()->orderBy('name')->get();
        $accounts = Account::query()->with('vendor')->orderBy('id')->get();
        $operatingSystemOptions = app(CatalogOptions::class)->serviceOperatingSystems();

        return view('services.create', compact('vendors', 'accounts', 'operatingSystemOptions'));
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        Service::query()->create($request->validated());

        return redirect()->route('services.index')->with('status', __('messages.status_saved'));
    }

    public function show(Service $service): View
    {
        $service->load('vendor', 'account', 'subscriptions');

        return view('services.show', compact('service'));
    }

    public function edit(Service $service): View
    {
        $vendors = Vendor::query()->orderBy('name')->get();
        $accounts = Account::query()->with('vendor')->orderBy('id')->get();
        $operatingSystemOptions = app(CatalogOptions::class)->serviceOperatingSystems();
        $hasCredentialPassword = $service->hasStoredCredentialPassword();

        return view('services.edit', compact('service', 'vendors', 'accounts', 'operatingSystemOptions', 'hasCredentialPassword'));
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $validated = $request->validated();
        if (($validated['credential_password'] ?? '') === '') {
            unset($validated['credential_password']);
        }

        $service->update($validated);

        return redirect()->route('services.index')->with('status', __('messages.status_saved'));
    }

    public function destroy(Service $service): RedirectResponse
    {
        return $this->deleteResourceAndRedirect(fn () => $service->delete(), 'services.index');
    }
}
