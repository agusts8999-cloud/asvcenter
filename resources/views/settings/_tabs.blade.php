@php
    $current = $tab ?? '';
@endphp
<nav class="settings-tabs" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #334155">
    <a href="{{ route('settings.profile.edit') }}"
       class="{{ $current === 'profile' ? 'tab-active' : '' }}"
       style="padding:6px 10px;border-radius:8px;{{ $current === 'profile' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.profile_menu') }}</a>
    @can('settings.manage')
        <a href="{{ route('settings.system') }}" class="{{ $current === 'system' ? 'tab-active' : '' }}" style="padding:6px 10px;border-radius:8px;{{ $current === 'system' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.tabs.system') }}</a>
        <a href="{{ route('settings.currency') }}" class="{{ $current === 'currency' ? 'tab-active' : '' }}" style="padding:6px 10px;border-radius:8px;{{ $current === 'currency' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.tabs.currency') }}</a>
        <a href="{{ route('settings.locale') }}" class="{{ $current === 'locale' ? 'tab-active' : '' }}" style="padding:6px 10px;border-radius:8px;{{ $current === 'locale' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.tabs.locale') }}</a>
        <a href="{{ route('settings.roles') }}" class="{{ $current === 'roles' ? 'tab-active' : '' }}" style="padding:6px 10px;border-radius:8px;{{ $current === 'roles' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.tabs.roles') }}</a>
        <a href="{{ route('settings.database') }}" class="{{ $current === 'database' ? 'tab-active' : '' }}" style="padding:6px 10px;border-radius:8px;{{ $current === 'database' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.tabs.database') }}</a>
        <a href="{{ route('settings.whatsapp') }}" class="{{ $current === 'whatsapp' ? 'tab-active' : '' }}" style="padding:6px 10px;border-radius:8px;{{ $current === 'whatsapp' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.tabs.whatsapp') }}</a>
        <a href="{{ route('settings.telegram') }}" class="{{ $current === 'telegram' ? 'tab-active' : '' }}" style="padding:6px 10px;border-radius:8px;{{ $current === 'telegram' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.tabs.telegram') }}</a>
        <a href="{{ route('settings.gui') }}" class="{{ $current === 'gui' ? 'tab-active' : '' }}" style="padding:6px 10px;border-radius:8px;{{ $current === 'gui' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.tabs.gui') }}</a>
        <a href="{{ route('settings.email') }}" class="{{ $current === 'email' ? 'tab-active' : '' }}" style="padding:6px 10px;border-radius:8px;{{ $current === 'email' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.tabs.email') }}</a>
        <a href="{{ route('settings.catalog') }}" class="{{ $current === 'catalog' ? 'tab-active' : '' }}" style="padding:6px 10px;border-radius:8px;{{ $current === 'catalog' ? 'background:#0ea5e9;color:#fff' : '' }}">{{ __('settings.tabs.catalog') }}</a>
    @endcan
</nav>
