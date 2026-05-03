{{-- Tautan modul (dipakai navigasi horizontal atau sidebar vertikal) --}}
@can('dashboard.view')
    <a class="nav-link" href="{{ route('dashboard') }}" title="{{ __('messages.dashboard') }}">@include('layouts.partials.nav-icon', ['icon' => 'dashboard'])<span class="nav-link-label">{{ __('messages.dashboard') }}</span></a>
@endcan
@can('vendors.view')
    <a class="nav-link" href="{{ route('vendors.index') }}" title="{{ __('messages.vendors') }}">@include('layouts.partials.nav-icon', ['icon' => 'vendors'])<span class="nav-link-label">{{ __('messages.vendors') }}</span></a>
@endcan
@can('accounts.view')
    <a class="nav-link" href="{{ route('accounts.index') }}" title="{{ __('messages.accounts') }}">@include('layouts.partials.nav-icon', ['icon' => 'accounts'])<span class="nav-link-label">{{ __('messages.accounts') }}</span></a>
@endcan
@can('services.view')
    <a class="nav-link" href="{{ route('services.index') }}" title="{{ __('messages.services') }}">@include('layouts.partials.nav-icon', ['icon' => 'services'])<span class="nav-link-label">{{ __('messages.services') }}</span></a>
@endcan
@can('subscriptions.view')
    <a class="nav-link" href="{{ route('subscriptions.index') }}" title="{{ __('messages.subscriptions') }}">@include('layouts.partials.nav-icon', ['icon' => 'subscriptions'])<span class="nav-link-label">{{ __('messages.subscriptions') }}</span></a>
@endcan
@can('transactions.view')
    <a class="nav-link" href="{{ route('transactions.index') }}" title="{{ __('messages.transactions') }}">@include('layouts.partials.nav-icon', ['icon' => 'transactions'])<span class="nav-link-label">{{ __('messages.transactions') }}</span></a>
@endcan
@can('customers.view')
    <a class="nav-link" href="{{ route('customers.index') }}" title="{{ __('messages.customers') }}">@include('layouts.partials.nav-icon', ['icon' => 'customers'])<span class="nav-link-label">{{ __('messages.customers') }}</span></a>
@endcan
@can('sales.view')
    <a class="nav-link" href="{{ route('sales.index') }}" title="{{ __('messages.sales') }}">@include('layouts.partials.nav-icon', ['icon' => 'sales'])<span class="nav-link-label">{{ __('messages.sales') }}</span></a>
@endcan
@can('deposits.view')
    <a class="nav-link" href="{{ route('deposits.index') }}" title="{{ __('messages.deposits') }}">@include('layouts.partials.nav-icon', ['icon' => 'deposits'])<span class="nav-link-label">{{ __('messages.deposits') }}</span></a>
@endcan
@can('bank_accounts.view')
    <a class="nav-link" href="{{ route('bank-accounts.index') }}" title="{{ __('messages.bank_accounts') }}">@include('layouts.partials.nav-icon', ['icon' => 'bank_accounts'])<span class="nav-link-label">{{ __('messages.bank_accounts') }}</span></a>
@endcan
@can('users.view')
    <a class="nav-link" href="{{ route('users.index') }}" title="{{ __('messages.users') }}">@include('layouts.partials.nav-icon', ['icon' => 'users'])<span class="nav-link-label">{{ __('messages.users') }}</span></a>
@endcan
@can('settings.manage')
    <a class="nav-link" href="{{ route('settings.system') }}" title="{{ __('settings.center') }}">@include('layouts.partials.nav-icon', ['icon' => 'settings'])<span class="nav-link-label">{{ __('settings.center') }}</span></a>
@endcan
