<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Subscription */
class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'service_id' => $this->service_id,
            'vendor_id' => $this->vendor_id,
            'name' => $this->name,
            'price_usd' => (string) $this->price_usd,
            'billing_cycle' => $this->billing_cycle,
            'next_due_date' => $this->next_due_date?->toDateString(),
            'auto_renew' => (bool) $this->auto_renew,
            'metadata' => $this->metadata,
            'reminder_due_7' => (bool) $this->reminder_due_7,
            'reminder_due_3' => (bool) $this->reminder_due_3,
            'reminder_due_1' => (bool) $this->reminder_due_1,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
