<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\Vendor;
use App\Services\ExchangeRateService;
use App\Services\SubscriptionCostService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly SubscriptionCostService $costs,
        private readonly ExchangeRateService $rates,
    ) {}

    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('dashboard.view'), 403);

        if ($request->filled('display_currency')) {
            $c = strtoupper((string) $request->input('display_currency'));
            if (in_array($c, ['USD', 'IDR', 'BOTH'], true)) {
                session(['dashboard_display_currency' => $c]);
            }
        }
        $displayCurrency = (string) session('dashboard_display_currency', 'IDR');
        if (! in_array($displayCurrency, ['USD', 'IDR', 'BOTH'], true)) {
            $displayCurrency = 'IDR';
        }

        $subscriptions = Subscription::query()->with('vendor')->get();
        $rate = $this->rates->latestFromTransactions();
        $monthlyUsd = $this->costs->sumMonthlyUsd($subscriptions, $rate);
        $monthlyIdr = $this->costs->sumMonthlyIdr($subscriptions, $rate);

        $vendorSegments = [];
        foreach ($subscriptions->groupBy('vendor_id') as $vendorId => $subs) {
            $vendor = $subs->first()?->vendor ?? Vendor::query()->find($vendorId);
            $vendorSegments[] = [
                'label' => $vendor?->name ?? (string) $vendorId,
                'usd' => (float) $this->costs->sumMonthlyUsd($subs, $rate),
                'idr' => $rate ? (float) $this->costs->sumMonthlyIdr($subs, $rate) : 0.0,
            ];
        }

        $upcoming = Subscription::query()
            ->with(['vendor', 'service'])
            ->whereDate('next_due_date', '<=', now()->addDays(7)->toDateString())
            ->whereDate('next_due_date', '>=', now()->toDateString())
            ->orderBy('next_due_date')
            ->get();

        $activeServices = Service::query()->where('status', 'active')->count();

        $incomeMonthlyIdr = (float) CustomerPayment::query()
            ->where('status', CustomerPayment::STATUS_PAID)
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ])
            ->sum('amount_idr');

        $expenseMonthlyIdr = $monthlyIdr !== null ? (float) $monthlyIdr : null;
        $netMonthlyIdr = $expenseMonthlyIdr !== null ? $incomeMonthlyIdr - $expenseMonthlyIdr : null;

        $byVendor = [];
        foreach ($subscriptions->groupBy('vendor_id') as $vendorId => $subs) {
            /** @var \Illuminate\Support\Collection<int, Subscription> $subs */
            $vendor = $subs->first()?->vendor ?? Vendor::query()->find($vendorId);
            $byVendor[] = [
                'vendor' => $vendor?->name ?? (string) $vendorId,
                'monthly_usd' => $this->costs->sumMonthlyUsd($subs, $rate),
                'monthly_idr' => $rate ? $this->costs->sumMonthlyIdr($subs, $rate) : null,
            ];
        }

        $reminders = Subscription::query()
            ->with('vendor')
            ->where(function ($q) {
                $q->where('reminder_due_7', true)
                    ->orWhere('reminder_due_3', true)
                    ->orWhere('reminder_due_1', true);
            })
            ->orderBy('next_due_date')
            ->limit(50)
            ->get();

        $user = $request->user();

        return view('dashboard', compact(
            'monthlyUsd',
            'monthlyIdr',
            'rate',
            'upcoming',
            'activeServices',
            'byVendor',
            'reminders',
            'user',
            'displayCurrency',
            'vendorSegments',
            'incomeMonthlyIdr',
            'expenseMonthlyIdr',
            'netMonthlyIdr',
        ));
    }
}
