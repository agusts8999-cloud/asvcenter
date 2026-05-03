<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Subscription::class, 'subscription');
    }

    public function index(): View
    {
        $subscriptions = Subscription::query()
            ->with(['vendor', 'service'])
            ->orderBy('next_due_date')
            ->paginate(15);

        return view('subscriptions.index', compact('subscriptions'));
    }

    public function create(): View
    {
        $vendors = Vendor::query()->orderBy('name')->get();
        $services = Service::query()->with('vendor')->orderBy('name')->get();

        return view('subscriptions.create', compact('vendors', 'services'));
    }

    public function store(StoreSubscriptionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['auto_renew'] = $request->boolean('auto_renew');
        Subscription::query()->create($data);

        return redirect()->route('subscriptions.index')->with('status', __('messages.status_saved'));
    }

    public function show(Subscription $subscription): View
    {
        $subscription->load('vendor', 'service', 'transactions');

        return view('subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription): View
    {
        $vendors = Vendor::query()->orderBy('name')->get();
        $services = Service::query()->with('vendor')->orderBy('name')->get();

        return view('subscriptions.edit', compact('subscription', 'vendors', 'services'));
    }

    public function update(UpdateSubscriptionRequest $request, Subscription $subscription): RedirectResponse
    {
        $data = $request->validated();
        $data['auto_renew'] = $request->boolean('auto_renew');
        $subscription->update($data);

        return redirect()->route('subscriptions.index')->with('status', __('messages.status_saved'));
    }

    public function destroy(Subscription $subscription): RedirectResponse
    {
        return $this->deleteResourceAndRedirect(fn () => $subscription->delete(), 'subscriptions.index');
    }
}
