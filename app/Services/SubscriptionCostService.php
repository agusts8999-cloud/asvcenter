<?php

namespace App\Services;

use App\Models\Subscription;
use Illuminate\Support\Collection;

class SubscriptionCostService
{
    /**
     * Nilai tagihan per bulan dalam mata uang vendor (kolom price_usd: USD atau IDR menurut vendor).
     */
    public function monthlyInVendorCurrency(Subscription $subscription): string
    {
        $subscription->loadMissing('vendor');
        $price = (string) $subscription->price_usd;

        return match ($subscription->billing_cycle) {
            'monthly' => $price,
            'yearly' => bcdiv($price, '12', 2),
            default => '0.00',
        };
    }

    /**
     * Setara USD untuk agregasi (IDR vendor: bagi kurs; USD vendor: nilai langsung).
     */
    public function monthlyUsdEquivalent(Subscription $subscription, ?string $idrPerUsd): string
    {
        $subscription->loadMissing('vendor');
        $native = $this->monthlyInVendorCurrency($subscription);

        if ($subscription->vendor?->currency === 'IDR') {
            if ($idrPerUsd === null || bccomp((string) $idrPerUsd, '0', 2) <= 0) {
                return '0.00';
            }

            return bcdiv($native, (string) $idrPerUsd, 2);
        }

        return $native;
    }

    /**
     * Total estimasi biaya bulanan dinyatakan dalam USD (setara).
     */
    public function sumMonthlyUsd(Collection $subscriptions, ?string $idrPerUsd): string
    {
        $total = '0.00';
        foreach ($subscriptions as $subscription) {
            $part = $this->monthlyUsdEquivalent($subscription, $idrPerUsd);
            $total = bcadd($total, $part, 2);
        }

        return $total;
    }

    /**
     * Total beban bulanan dalam IDR (pool deposit): vendor IDR langsung; vendor USD × kurs.
     */
    public function sumMonthlyIdr(Collection $subscriptions, ?string $exchangeRate): ?string
    {
        if ($exchangeRate === null || bccomp((string) $exchangeRate, '0', 2) <= 0) {
            return null;
        }

        $total = '0.00';
        $rate = (string) $exchangeRate;

        foreach ($subscriptions as $subscription) {
            $subscription->loadMissing('vendor');
            $native = $this->monthlyInVendorCurrency($subscription);

            if ($subscription->vendor?->currency === 'IDR') {
                $total = bcadd($total, $native, 2);
            } else {
                $idrPart = bcdiv(bcmul($native, $rate, 4), '1', 2);
                $total = bcadd($total, $idrPart, 2);
            }
        }

        return $total;
    }
}
