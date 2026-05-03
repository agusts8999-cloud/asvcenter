<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('subscriptions:check-reminders')->dailyAt('06:00');
