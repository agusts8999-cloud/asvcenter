<?php

namespace App\Providers;

use App\Models\Account;
use App\Models\BankAccount;
use App\Models\Customer;
use App\Models\DepositEntry;
use App\Models\ReferenceNote;
use App\Models\Sale;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Vendor;
use App\Policies\AccountPolicy;
use App\Policies\BankAccountPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\DepositEntryPolicy;
use App\Policies\ReferenceNotePolicy;
use App\Policies\SalePolicy;
use App\Policies\ServicePolicy;
use App\Policies\SubscriptionPolicy;
use App\Policies\TransactionPolicy;
use App\Policies\UserPolicy;
use App\Policies\VendorPolicy;
use App\Services\MailSettingsConfigurator;
use App\Services\SettingsService;
use App\Support\AppReleaseInfo;
use App\Support\CatalogOptions;
use App\Support\CurrencyFormatter;
use App\Support\SettingKeys;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $helpers = base_path('app/helpers.php');
        if (is_file($helpers)) {
            require_once $helpers;
        }

        $this->app->singleton(CurrencyFormatter::class, function ($app) {
            return new CurrencyFormatter($app->make(SettingsService::class));
        });

        $this->app->singleton(CatalogOptions::class, function ($app) {
            return new CatalogOptions($app->make(SettingsService::class));
        });
    }

    public function boot(): void
    {
        View::share('appReleaseInfo', $this->app->make(AppReleaseInfo::class));

        try {
            if (Schema::hasTable('settings')) {
                $settings = app(SettingsService::class);
                View::share('currencySymbolIdr', $settings->get(SettingKeys::CURRENCY_SYMBOL_IDR) ?: 'Rp');
                View::share('currencySymbolUsd', $settings->get(SettingKeys::CURRENCY_SYMBOL_USD) ?: '$');
                View::share('guiTheme', $settings->get(SettingKeys::GUI_THEME, 'dark') ?: 'dark');
                View::share('guiDensity', $settings->get(SettingKeys::GUI_DENSITY, 'comfortable') ?: 'comfortable');
                View::share('guiLayout', $settings->get(SettingKeys::GUI_LAYOUT, 'topnav') ?: 'topnav');
                View::share('guiShowMenu', ($settings->get(SettingKeys::GUI_SHOW_MENU, '1') !== '0'));
                View::share('guiShowAppTitle', ($settings->get(SettingKeys::GUI_SHOW_APP_TITLE, '1') !== '0'));
                View::share('guiShowProfile', ($settings->get(SettingKeys::GUI_SHOW_PROFILE, '1') !== '0'));
                View::share('guiShowNotifications', ($settings->get(SettingKeys::GUI_SHOW_NOTIFICATIONS, '1') !== '0'));
                View::share('guiShowAppVersion', ($settings->get(SettingKeys::GUI_SHOW_APP_VERSION, '1') !== '0'));
                $logoPathRaw = $settings->get(SettingKeys::SYSTEM_LOGO_PATH, '');
                $logoTrim = is_string($logoPathRaw) ? trim($logoPathRaw) : '';
                View::share('systemLogoUrl', public_storage_url($logoTrim !== '' ? $logoTrim : null));
                View::share('systemCredits', $settings->get(SettingKeys::SYSTEM_CREDITS, '') ?: '');
                View::share('systemContactPhone', $settings->get(SettingKeys::SYSTEM_CONTACT_PHONE, '') ?: '');
                View::share('systemContactEmail', $settings->get(SettingKeys::SYSTEM_CONTACT_EMAIL, '') ?: '');
            } else {
                View::share('currencySymbolIdr', 'Rp');
                View::share('currencySymbolUsd', '$');
                View::share('guiTheme', 'dark');
                View::share('guiDensity', 'comfortable');
                View::share('guiLayout', 'topnav');
                View::share('guiShowMenu', true);
                View::share('guiShowAppTitle', true);
                View::share('guiShowProfile', true);
                View::share('guiShowNotifications', true);
                View::share('guiShowAppVersion', true);
                View::share('systemLogoUrl', null);
                View::share('systemCredits', '');
                View::share('systemContactPhone', '');
                View::share('systemContactEmail', '');
            }
        } catch (\Throwable) {
            View::share('currencySymbolIdr', 'Rp');
            View::share('currencySymbolUsd', '$');
            View::share('guiTheme', 'dark');
            View::share('guiDensity', 'comfortable');
            View::share('guiLayout', 'topnav');
            View::share('guiShowMenu', true);
            View::share('guiShowAppTitle', true);
            View::share('guiShowProfile', true);
            View::share('guiShowNotifications', true);
            View::share('guiShowAppVersion', true);
            View::share('systemLogoUrl', null);
            View::share('systemCredits', '');
            View::share('systemContactPhone', '');
            View::share('systemContactEmail', '');
        }

        View::composer('layouts.app', function ($view) {
            $thousand = '.';
            $decimal = ',';
            try {
                if (Schema::hasTable('settings')) {
                    $s = app(SettingsService::class);
                    $thousand = $s->get(SettingKeys::CURRENCY_THOUSAND_SEP) ?: '.';
                    $decimal = $s->get(SettingKeys::CURRENCY_DECIMAL_SEP) ?: ',';
                }
            } catch (\Throwable) {
            }

            $navDueSoonCount = 0;
            if (auth()->check() && auth()->user()->can('dashboard.view')) {
                $navDueSoonCount = Subscription::query()
                    ->whereDate('next_due_date', '<=', now()->addDays(7)->toDateString())
                    ->whereDate('next_due_date', '>=', now()->toDateString())
                    ->count();
            }

            $view->with(compact('thousand', 'decimal', 'navDueSoonCount'));
        });

        Gate::policy(Vendor::class, VendorPolicy::class);
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(Sale::class, SalePolicy::class);
        Gate::policy(BankAccount::class, BankAccountPolicy::class);
        Gate::policy(DepositEntry::class, DepositEntryPolicy::class);
        Gate::policy(Account::class, AccountPolicy::class);
        Gate::policy(Service::class, ServicePolicy::class);
        Gate::policy(Subscription::class, SubscriptionPolicy::class);
        Gate::policy(Transaction::class, TransactionPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(ReferenceNote::class, ReferenceNotePolicy::class);

        try {
            app(MailSettingsConfigurator::class)->apply();
        } catch (\Throwable) {
        }
    }
}
