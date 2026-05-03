<?php

namespace App\Console\Commands;

use App\Services\SubscriptionReminderService;
use Illuminate\Console\Command;

class CheckSubscriptionReminders extends Command
{
    protected $signature = 'subscriptions:check-reminders';

    protected $description = 'Perbarui flag pengingat jatuh tempo langganan (7/3/1 hari)';

    public function handle(SubscriptionReminderService $reminders): int
    {
        $n = $reminders->syncAll();
        $this->info(__('messages.reminder_done', ['n' => $n]));

        return self::SUCCESS;
    }
}
