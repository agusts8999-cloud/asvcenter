@if (($guiLayout ?? 'topnav') === 'sidebar')
    <button
        type="button"
        id="sidebar-drawer-toggle"
        class="sidebar-drawer-toggle"
        aria-controls="app-sidebar-aside"
        aria-expanded="false"
        data-label-open="{{ __('settings.gui.sidebar_open_menu') }}"
        data-label-close="{{ __('settings.gui.sidebar_close_menu') }}"
        aria-label="{{ __('settings.gui.sidebar_open_menu') }}"
    >
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>
@endif

{{-- Catatan (header): izin reference_notes.* — jalankan migrasi sync_reference_notes jika menu tidak muncul --}}
@canany(['reference_notes.view', 'reference_notes.create'])
    <a
        href="{{ route('reference-notes.index') }}"
        style="padding:6px 10px;border-radius:8px;white-space:nowrap;font-size:14px{{ request()->routeIs('reference-notes.*') ? ';background:#0ea5e9;color:#fff' : '' }}"
    >{{ __('messages.reference_notes') }}</a>
@endcanany

@if ($guiShowNotifications ?? true)
    @can('dashboard.view')
        <a href="{{ route('dashboard') }}#section-upcoming" title="{{ __('dashboard.nav_notifications') }}" style="position:relative;display:inline-flex;align-items:center;padding:4px 8px;text-decoration:none" aria-label="{{ __('dashboard.nav_notifications') }}">
            <span aria-hidden="true" style="font-size:18px;line-height:1">🔔</span>
            @if (($navDueSoonCount ?? 0) > 0)
                <span style="position:absolute;top:-6px;right:-4px;background:#b91c1c;color:#fff;border-radius:999px;font-size:11px;min-width:18px;text-align:center;line-height:18px;padding:0 5px">{{ $navDueSoonCount }}</span>
            @endif
        </a>
    @endcan
@endif

<form method="post" action="{{ route('locale.update') }}" style="display:flex;gap:8px;align-items:center">
    @csrf
    <label for="locale" class="muted">{{ __('messages.language') }}</label>
    <select id="locale" name="locale" onchange="this.form.submit()" style="width:auto;max-width:140px">
        <option value="id" @selected(app()->getLocale() === 'id')>Indonesia</option>
        <option value="en" @selected(app()->getLocale() === 'en')>English</option>
    </select>
</form>

@if ($guiShowProfile ?? true)
    <a href="{{ route('settings.profile.edit') }}">{{ __('settings.profile_menu') }}</a>
@endif

<form method="post" action="{{ route('logout') }}">
    @csrf
    <button type="submit">{{ __('messages.logout') }}</button>
</form>
