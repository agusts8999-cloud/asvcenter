<?php

namespace App\Services;

use App\Models\Transaction;

class TransactionAmountService
{
    public function apply(Transaction $transaction): void
    {
        $transaction->loadMissing('vendor');
        $rate = (string) $transaction->exchange_rate;

        if ($rate === '' || bccomp($rate, '0', 2) <= 0) {
            return;
        }

        if ($transaction->vendor?->currency === 'IDR') {
            $idr = (string) $transaction->amount_idr;
            if ($idr === '') {
                return;
            }
            $transaction->amount_usd = bcdiv($idr, $rate, 2);

            return;
        }

        $usd = (string) $transaction->amount_usd;
        if ($usd === '') {
            return;
        }

        $transaction->amount_idr = bcdiv(bcmul($usd, $rate, 4), '1', 2);
    }
}
