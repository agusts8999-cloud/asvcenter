<?php

namespace App\Services;

use App\Models\Subscription;
use Carbon\CarbonInterface;

class SubscriptionReminderService
{
    public function syncAll(?CarbonInterface $today = null): int
    {
        $today = ($today ?? now())->startOfDay();
        $updated = 0;

        Subscription::query()->orderBy('id')->chunkById(200, function ($subscriptions) use ($today, &$updated) {
            foreach ($subscriptions as $subscription) {
                $due = $subscription->next_due_date->copy()->startOfDay();

                if ($due->lt($today)) {
                    $flags = [false, false, false];
                } else {
                    $flags = [
                        $due->lte($today->copy()->addDays(7)),
                        $due->lte($today->copy()->addDays(3)),
                        $due->lte($today->copy()->addDays(1)),
                    ];
                }

                if (
                    $subscription->reminder_due_7 !== $flags[0]
                    || $subscription->reminder_due_3 !== $flags[1]
                    || $subscription->reminder_due_1 !== $flags[2]
                ) {
                    $subscription->forceFill([
                        'reminder_due_7' => $flags[0],
                        'reminder_due_3' => $flags[1],
                        'reminder_due_1' => $flags[2],
                    ])->saveQuietly();
                    $updated++;
                }
            }
        });

        return $updated;
    }
}
