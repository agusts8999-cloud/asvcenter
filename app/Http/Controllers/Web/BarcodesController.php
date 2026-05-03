<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarcodesController extends Controller
{
    public function print(Request $request): View
    {
        $items = [];

        if ($request->filled('vendor_id')) {
            $vendor = Vendor::query()->findOrFail((int) $request->input('vendor_id'));
            $this->authorize('view', $vendor);
            $items[] = [
                'type' => 'vendor',
                'label' => __('barcodes.types.vendor'),
                'title' => $vendor->name,
                'code' => $vendor->code ?? '',
            ];
        }

        if ($request->filled('customer_id')) {
            $customer = Customer::query()->findOrFail((int) $request->input('customer_id'));
            $this->authorize('view', $customer);
            $items[] = [
                'type' => 'customer',
                'label' => __('barcodes.types.customer'),
                'title' => $customer->name,
                'code' => $customer->code ?? '',
            ];
        }

        if ($request->filled('service_id')) {
            $service = Service::query()->findOrFail((int) $request->input('service_id'));
            $this->authorize('view', $service);
            $items[] = [
                'type' => 'service',
                'label' => __('barcodes.types.service'),
                'title' => $service->name,
                'code' => $service->code ?? '',
            ];
        }

        if ($request->filled('subscription_id')) {
            $subscription = Subscription::query()->findOrFail((int) $request->input('subscription_id'));
            $this->authorize('view', $subscription);
            $items[] = [
                'type' => 'subscription',
                'label' => __('barcodes.types.subscription'),
                'title' => $subscription->name,
                'code' => $subscription->code ?? '',
            ];
        }

        if ($request->filled('sale_id')) {
            $sale = Sale::query()->findOrFail((int) $request->input('sale_id'));
            $this->authorize('view', $sale);
            $items[] = [
                'type' => 'sale',
                'label' => __('barcodes.types.sale'),
                'title' => $sale->name,
                'code' => $sale->code ?? '',
            ];
        }

        abort_if(count($items) === 0, 404);

        return view('barcodes.print', compact('items'));
    }
}
