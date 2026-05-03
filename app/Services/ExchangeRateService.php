<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\Schema;

class ExchangeRateService
{
    public function __construct(
        private readonly FxRateService $fxRates,
    ) {}

    /**
     * Kurs IDR per 1 USD: prioritas kurs pusat (fx_rates), lalu transaksi terakhir.
     */
    public function latestFromTransactions(): ?string
    {
        if (Schema::hasTable('fx_rates')) {
            $fromFx = $this->fxRates->currentIdrPerUsd();
            if ($fromFx !== null && $fromFx !== '') {
                return $fromFx;
            }
        }

        $row = Transaction::query()
            ->orderByDesc('paid_at')
            ->orderByDesc('created_at')
            ->first(['exchange_rate']);

        return $row?->exchange_rate !== null ? (string) $row->exchange_rate : null;
    }
}
