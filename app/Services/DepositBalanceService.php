<?php

namespace App\Services;

use App\Models\DepositEntry;
use App\Models\Transaction;
use Illuminate\Support\Facades\Schema;

final class DepositBalanceService
{
    private function sumToString(?string $value): string
    {
        if ($value === null || $value === '') {
            return '0.00';
        }

        return bcadd((string) $value, '0', 2);
    }

    public function totalDepositedIdr(): string
    {
        if (! Schema::hasTable('deposit_entries')) {
            return '0.00';
        }

        $raw = DepositEntry::query()->sum('amount_idr');

        return $this->sumToString($raw !== null ? (string) $raw : null);
    }

    public function totalSpentIdr(): string
    {
        $raw = Transaction::query()->sum('amount_idr');

        return $this->sumToString($raw !== null ? (string) $raw : null);
    }

    public function availableIdr(): string
    {
        $in = $this->totalDepositedIdr();
        $out = $this->totalSpentIdr();

        return bcsub($in, $out, 2);
    }
}
