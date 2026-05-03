<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerPaymentRequest;
use App\Models\Customer;
use App\Models\CustomerPayment;
use Illuminate\Http\RedirectResponse;

class CustomerPaymentController extends Controller
{
    public function store(StoreCustomerPaymentRequest $request, Customer $customer): RedirectResponse
    {
        $customer->payments()->create($request->validated());

        return redirect()->route('customers.show', $customer)->with('status', __('messages.status_saved'));
    }

    public function destroy(Customer $customer, CustomerPayment $payment): RedirectResponse
    {
        abort_unless($payment->customer_id === $customer->id, 404);
        $this->authorize('update', $customer);

        return $this->deleteResourceAndRedirect(
            fn () => $payment->delete(),
            'customers.show',
            $customer,
        );
    }
}
