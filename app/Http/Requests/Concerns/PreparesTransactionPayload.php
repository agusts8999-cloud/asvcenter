<?php

namespace App\Http\Requests\Concerns;

trait PreparesTransactionPayload
{
    /**
     * Model attributes + kolom yang dipakai TransactionAmountService::apply.
     */
    public function transactionPayload(): array
    {
        $validated = $this->validated();
        $entry = $validated['amount_idr_entry'] ?? null;
        $cur = $validated['_vendor_currency'] ?? 'USD';
        unset($validated['amount_idr_entry'], $validated['_vendor_currency']);

        if ($cur === 'IDR') {
            $validated['amount_idr'] = $entry;
            $validated['amount_usd'] = '0';
        } else {
            unset($validated['amount_idr']);
        }

        if (empty($validated['paid_at'])) {
            $validated['paid_at'] = null;
        }

        return $validated;
    }
}
