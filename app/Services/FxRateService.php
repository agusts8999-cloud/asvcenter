<?php

namespace App\Services;

use App\Models\FxRate;
use App\Models\User;

final class FxRateService
{
    public function currentIdrPerUsd(): ?string
    {
        $row = FxRate::query()->latest('id')->first();

        return $row !== null ? (string) $row->idr_per_usd : null;
    }

    public function updateRate(string $idrPerUsd, ?User $user): FxRate
    {
        return FxRate::query()->create([
            'idr_per_usd' => $idrPerUsd,
            'updated_by' => $user?->id,
        ]);
    }
}
