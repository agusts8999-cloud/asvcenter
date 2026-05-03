<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Customer::class, 'customer');
    }

    public function index(): View
    {
        $customers = Customer::query()
            ->with([
                'service',
                'sale',
                'payments' => fn ($q) => $q->orderByDesc('paid_at')->orderByDesc('id'),
            ])
            ->orderBy('name')
            ->paginate(15);

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        $services = Service::query()->orderBy('name')->get();
        $sales = Sale::query()->orderBy('name')->get();

        return view('customers.create', compact('services', 'sales'));
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        Customer::query()->create($request->validated());

        return redirect()->route('customers.index')->with('status', __('messages.status_saved'));
    }

    public function show(Customer $customer): View
    {
        $customer->load(['service', 'sale', 'payments' => fn ($q) => $q->orderByDesc('paid_at')->orderByDesc('id')]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        $services = Service::query()->orderBy('name')->get();
        $sales = Sale::query()->orderBy('name')->get();

        return view('customers.edit', compact('customer', 'services', 'sales'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()->route('customers.index')->with('status', __('messages.status_saved'));
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        return $this->deleteResourceAndRedirect(fn () => $customer->delete(), 'customers.index');
    }
}
