<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

final class TransactionFundingValidator
{
    public function __construct(
        private readonly DepositBalanceService $balance,
        private readonly TransactionAmountService $amounts,
    ) {}

    public function assertCanCreate(Transaction $transaction): void
    {
        if (! Schema::hasTable('deposit_entries')) {
            return;
        }

        $this->amounts->apply($transaction);
        $need = $transaction->amount_idr !== null ? (string) $transaction->amount_idr : '0.00';
        $avail = $this->balance->availableIdr();
        $this->assertSufficient($need, $avail);
    }

    public function assertCanUpdate(Transaction $new, string $previousAmountIdr): void
    {
        if (! Schema::hasTable('deposit_entries')) {
            return;
        }

        $this->amounts->apply($new);
        $credit = $previousAmountIdr;
        $need = $new->amount_idr !== null ? (string) $new->amount_idr : '0.00';
        $avail = $this->balance->availableIdr();
        $adjusted = bcadd($avail, $credit, 2);
        $this->assertSufficient($need, $adjusted);
    }

    private function assertSufficient(string $need, string $availablePool): void
    {
        if (bccomp($availablePool, $need, 2) < 0) {
            throw ValidationException::withMessages([
                'amount_usd' => __('deposits.insufficient_idr_balance'),
            ]);
        }
    }
}
