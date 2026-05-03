@php
    $guiTheme = $guiTheme ?? 'dark';
    $guiDensity = $guiDensity ?? 'comfortable';
    $guiLayout = $guiLayout ?? 'topnav';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('messages.app_title'))</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #0f172a; color: #e2e8f0; }
        a { color: #38bdf8; text-decoration: none; }
        .card { background: #1e293b; border: 1px solid #334155; border-radius: 10px; padding: 16px; margin: 12px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #334155; padding: 8px; text-align: left; vertical-align: top; }
        button, .btn { background: #0ea5e9; color: #fff; border: none; padding: 8px 12px; border-radius: 8px; cursor: pointer; display: inline-block; }
        .btn-danger { background: #b91c1c; }
        .btn-secondary { background: #334155; }
        input, select, textarea { width: 100%; max-width: 520px; padding: 8px; border-radius: 8px; border: 1px solid #334155; background: #0b1220; color: #e2e8f0; }
        label { display: block; margin-top: 8px; font-size: 12px; color: #94a3b8; }
        .flash { background: #14532d; color: #bbf7d0; padding: 10px; border-radius: 8px; margin: 8px 0; }
        .flash-warning { background: #78350f; color: #fef3c7; padding: 10px; border-radius: 8px; margin: 8px 0; }
        body.gui-theme-light .flash-warning { background: #fef3c7; color: #78350f; border: 1px solid #fbbf24; }
        .row-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .muted { color: #94a3b8; font-size: 13px; }
        body.gui-theme-light { background: #f8fafc; color: #0f172a; }
        body.gui-theme-light a { color: #0369a1; }
        body.gui-theme-light .card { background: #fff; border-color: #e2e8f0; }
        body.gui-theme-light th, body.gui-theme-light td { border-color: #e2e8f0; }
        body.gui-theme-light input, body.gui-theme-light select, body.gui-theme-light textarea { background: #fff; color: #0f172a; border-color: #cbd5e1; }
        body.gui-density-compact .card { padding: 10px; margin: 8px 0; }
        body.gui-density-compact .app-main-inner { padding: 10px 12px; }
        input.js-money-input { text-align: right; }
        .form-checkbox-row { margin-top: 16px; padding-top: 12px; border-top: 1px solid #334155; max-width: 520px; }
        .form-checkbox-label { display: flex !important; align-items: flex-start; gap: 10px; margin-top: 0 !important; cursor: pointer; font-size: 14px; color: #e2e8f0; line-height: 1.45; }
        .form-checkbox-input { width: 18px !important; height: 18px; max-width: 18px !important; min-width: 18px; margin-top: 2px; flex-shrink: 0; accent-color: #0ea5e9; cursor: pointer; }
        .form-checkbox-text { flex: 1; min-width: 0; }
        body.gui-theme-light .form-checkbox-row { border-color: #e2e8f0; }
        body.gui-theme-light .form-checkbox-label { color: #0f172a; }

        .password-wrap { position: relative; max-width: 520px; margin-top: 0; }
        .password-wrap input { padding-right: 42px; box-sizing: border-box; width: 100%; }
        .password-toggle {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            background: transparent; border: none; cursor: pointer; padding: 6px; margin: 0;
            color: #94a3b8; border-radius: 6px; display: flex; align-items: center; justify-content: center;
            width: auto; line-height: 0;
        }
        .password-toggle:hover { color: #e2e8f0; background: rgba(148, 163, 184, 0.12); }
        body.gui-theme-light .password-toggle { color: #64748b; }
        body.gui-theme-light .password-toggle:hover { color: #0f172a; background: rgba(100, 116, 139, 0.15); }
        .password-toggle:focus-visible { outline: 2px solid #0ea5e9; outline-offset: 2px; }
        .password-toggle svg { width: 20px; height: 20px; display: block; }
        .password-toggle .icon-hide { display: none; }
        .password-toggle.is-visible .icon-show { display: none; }
        .password-toggle.is-visible .icon-hide { display: block; }

        /* Modal konfirmasi hapus (menggantikan dialog browser) */
        .delete-confirm-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 200;
            background: rgba(15, 23, 42, 0.72);
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            box-sizing: border-box;
        }
        .delete-confirm-backdrop.is-open { display: flex; }
        body.delete-confirm-open { overflow: hidden; }
        .delete-confirm-dialog {
            width: 100%;
            max-width: min(40rem, 100%);
            min-height: 12rem;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 2rem 2.25rem 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.55);
            box-sizing: border-box;
        }
        .delete-confirm-title {
            margin: 0 0 0.75rem;
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.3;
            color: #f1f5f9;
        }
        .delete-confirm-message {
            margin: 0 0 1.75rem;
            font-size: 1.05rem;
            line-height: 1.55;
            color: #cbd5e1;
        }
        .delete-confirm-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: flex-end;
        }
        .delete-confirm-actions .btn { min-width: 7.5rem; padding: 10px 16px; font-size: 15px; }
        .delete-confirm-actions .btn-danger { min-width: 8.5rem; }
        body.gui-theme-light .delete-confirm-backdrop { background: rgba(15, 23, 42, 0.45); }
        body.gui-theme-light .delete-confirm-dialog {
            background: #fff;
            border-color: #e2e8f0;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
        }
        body.gui-theme-light .delete-confirm-title { color: #0f172a; }
        body.gui-theme-light .delete-confirm-message { color: #475569; }

        /* Top navigation (klasik) */
        header.app-header-top { max-width: 1100px; margin: 0 auto; padding: 16px; }
        header.app-header-top nav { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        main.app-main-top { max-width: 1100px; margin: 0 auto; padding: 16px; }

        /* Sidebar + header + konten + footer */
        .app-shell { display: flex; min-height: 100vh; align-items: stretch; }
        .app-shell--sidebar .app-sidebar {
            width: 230px;
            flex-shrink: 0;
            border-right: 1px solid #334155;
            padding: 16px 12px;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            box-sizing: border-box;
        }
        .app-shell--sidebar .app-sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
            align-items: stretch;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
        }
        .app-shell--sidebar .app-sidebar-brand {
            font-size: 13px; font-weight: 700; line-height: 1.3; padding-bottom: 12px; margin-bottom: 12px;
            border-bottom: 1px solid #334155; word-break: break-word;
        }
        .app-main-wrap { flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }
        .app-header-bar { border-bottom: 1px solid #334155; background: #0f172a; flex-shrink: 0; }
        .app-header-bar-inner {
            max-width: 1100px; margin: 0 auto; padding: 12px 16px;
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;
        }
        .app-shell--sidebar .app-header-bar-inner { justify-content: flex-end; }
        .app-header-right { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; margin-left: auto; }
        .app-title { font-size: 1rem; }
        .app-main-inner { flex: 1; max-width: 1100px; margin: 0 auto; width: 100%; padding: 16px; box-sizing: border-box; }
        .app-footer-bar {
            flex-shrink: 0; border-top: 1px solid #334155; padding: 10px 16px; font-size: 12px;
            max-width: 1100px; margin: 0 auto; width: 100%; box-sizing: border-box;
        }
        .app-footer-topnav { max-width: 1100px; margin: 0 auto; padding: 10px 16px 20px; font-size: 12px; border-top: 1px solid #334155; }

        body.gui-theme-light .app-shell--sidebar .app-sidebar-brand { border-color: #e2e8f0; }
        body.gui-theme-light .app-shell--sidebar .app-sidebar { background: #f8fafc; border-color: #e2e8f0; }
        body.gui-theme-light .app-header-bar { background: #f8fafc; border-color: #e2e8f0; }
        body.gui-theme-light .app-footer-bar, body.gui-theme-light .app-footer-topnav { border-color: #e2e8f0; }

        /* Nav links + icons (sidebar & topnav) */
        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: inherit;
            text-decoration: none;
            box-sizing: border-box;
        }
        .nav-link-icon {
            width: 1.25rem;
            height: 1.25rem;
            flex-shrink: 0;
        }
        header.app-header-top .nav-link {
            padding: 6px 10px;
            border-radius: 8px;
            white-space: nowrap;
        }
        header.app-header-top nav .nav-link:hover { background: rgba(56, 189, 248, 0.12); }
        body.gui-theme-light header.app-header-top nav .nav-link:hover { background: rgba(3, 105, 161, 0.08); }

        .app-shell--sidebar .app-sidebar-nav .nav-link {
            width: 100%;
            padding: 8px 10px;
            border-radius: 8px;
            color: #e2e8f0;
        }
        body.gui-theme-light .app-shell--sidebar .app-sidebar-nav .nav-link { color: #0f172a; }
        .app-shell--sidebar .app-sidebar-nav .nav-link:hover { background: rgba(56, 189, 248, 0.08); }
        body.gui-theme-light .app-shell--sidebar .app-sidebar-nav .nav-link:hover { background: rgba(3, 105, 161, 0.08); }

        /* Desktop: sidebar collapsed (narrow) */
        @media (min-width: 769px) {
            body.sidebar-collapsed .app-shell--sidebar .app-sidebar {
                width: 60px;
                padding: 12px 8px;
            }
            body.sidebar-collapsed .app-shell--sidebar .app-sidebar-brand > span { display: none; }
            body.sidebar-collapsed .app-shell--sidebar .app-sidebar-brand { padding-bottom: 8px; margin-bottom: 8px; text-align: center; align-items: center !important; }
            body.sidebar-collapsed .app-shell--sidebar .app-sidebar-brand img { margin: 0 auto; }
            body.sidebar-collapsed .app-shell--sidebar .app-sidebar-nav .nav-link {
                justify-content: center;
                padding-left: 6px;
                padding-right: 6px;
            }
            body.sidebar-collapsed .app-shell--sidebar .nav-link-label { display: none; }
            body.sidebar-collapsed .app-shell--sidebar .sidebar-collapse-toggle .sidebar-collapse-toggle-text { display: none; }
        }

        .sidebar-collapse-toggle {
            margin-top: 8px;
            flex-shrink: 0;
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            font-size: 13px;
        }
        .sidebar-collapse-toggle svg { flex-shrink: 0; }

        @media (max-width: 768px) {
            .sidebar-collapse-toggle { display: none !important; }
        }

        /* Mobile drawer + backdrop */
        .app-sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 45;
            margin: 0;
            padding: 0;
            border: none;
            background: rgba(15, 23, 42, 0.55);
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
        }
        body.gui-theme-light .app-sidebar-backdrop { background: rgba(15, 23, 42, 0.35); }
        .app-sidebar-backdrop.is-visible { display: block; }
        @media (min-width: 769px) {
            .app-sidebar-backdrop { display: none !important; }
        }

        @media (max-width: 768px) {
            body.sidebar-drawer-open { overflow: hidden; }
            .app-shell--sidebar .app-sidebar {
                position: fixed;
                left: 0;
                top: 0;
                height: 100vh;
                height: 100dvh;
                width: min(280px, 90vw);
                z-index: 50;
                transform: translateX(-100%);
                transition: transform 0.2s ease;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }
            .app-shell--sidebar.sidebar-drawer-open .app-sidebar {
                transform: translateX(0);
            }
        }

        .sidebar-drawer-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            padding: 8px 10px;
            border-radius: 8px;
            background: #334155;
            color: #f8fafc;
            border: none;
            cursor: pointer;
        }
        body.gui-theme-light .sidebar-drawer-toggle {
            background: #e2e8f0;
            color: #0f172a;
        }
        @media (max-width: 768px) {
            .sidebar-drawer-toggle { display: inline-flex; }
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    @if ($guiTheme === 'dark')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    @endif
    @stack('styles')
</head>
<body
    class="gui-theme-{{ $guiTheme }} gui-density-{{ $guiDensity }}@if(auth()->check() && ($guiLayout ?? 'topnav') === 'sidebar') app-layout-sidebar @endif"
    data-app-locale="{{ app()->getLocale() }}"
    data-thousand-sep="{{ $thousand ?? '.' }}"
    data-decimal-sep="{{ $decimal ?? ',' }}"
>
@if(auth()->check() && ($guiLayout ?? 'topnav') === 'sidebar')
    <div class="app-shell app-shell--sidebar">
        <button type="button" class="app-sidebar-backdrop" id="app-sidebar-backdrop" aria-hidden="true" tabindex="-1"></button>
        @if(($guiShowMenu ?? true) || ($guiShowAppTitle ?? true))
            <aside class="app-sidebar" id="app-sidebar-aside" aria-label="{{ __('settings.gui.aria_sidebar_nav') }}">
                @if(($guiShowAppTitle ?? true) || filled($systemLogoUrl ?? null))
                    <div class="app-sidebar-brand" style="display:flex;flex-direction:column;gap:8px;align-items:flex-start">
                        @if(filled($systemLogoUrl ?? null))
                            <img src="{{ $systemLogoUrl }}" alt="" style="max-height:40px;max-width:200px;width:auto;height:auto;object-fit:contain;display:block">
                        @endif
                        @if($guiShowAppTitle ?? true)
                            <span>{{ __('messages.app_title') }}</span>
                        @endif
                    </div>
                @endif
                @if($guiShowMenu ?? true)
                    <nav class="app-sidebar-nav">
                        @include('layouts.partials.nav-links')
                    </nav>
                    <button
                        type="button"
                        class="sidebar-collapse-toggle btn-secondary"
                        id="sidebar-collapse-toggle"
                        data-label-narrow="{{ __('settings.gui.sidebar_toggle_collapse') }}"
                        data-label-expand="{{ __('settings.gui.sidebar_toggle_expand') }}"
                        title="{{ __('settings.gui.sidebar_toggle_collapse') }}"
                        aria-label="{{ __('settings.gui.sidebar_toggle_collapse') }}"
                        aria-expanded="true"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.75 19.5l-7.5-7.5 7.5-7.5m-6 15L5.25 12l7.5-7.5" />
                        </svg>
                        <span class="sidebar-collapse-toggle-text">{{ __('settings.gui.sidebar_toggle_collapse') }}</span>
                    </button>
                @endif
            </aside>
        @endif
        <div class="app-main-wrap">
            <header class="app-header-bar">
                <div class="app-header-bar-inner">
                    @include('layouts.partials.header-extras')
                </div>
            </header>
            <main class="app-main-inner">
                @if (session('status'))
                    <div class="flash">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="card" style="border-color:#b91c1c">
                        <ul style="margin:0;padding-left:18px">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
            @if($guiShowAppVersion ?? true)
                <footer class="app-footer-bar muted">
                    {{ __('settings.gui.footer_version_label') }} <strong>{{ $appReleaseInfo->label() }}</strong>
                </footer>
            @endif
        </div>
    </div>
@else
    <header class="app-header-top">
        <nav>
            @if(($guiShowAppTitle ?? true) || filled($systemLogoUrl ?? null))
                <span style="display:inline-flex;align-items:center;gap:10px;flex-wrap:wrap">
                    @if(filled($systemLogoUrl ?? null))
                        <img src="{{ $systemLogoUrl }}" alt="" style="max-height:36px;max-width:200px;width:auto;height:auto;object-fit:contain;display:block">
                    @endif
                    @if($guiShowAppTitle ?? true)
                        <strong>{{ __('messages.app_title') }}</strong>
                    @endif
                </span>
            @endif
            @auth
                @if($guiShowMenu ?? true)
                    @include('layouts.partials.nav-links')
                @endif
                <div style="margin-left:auto;display:flex;align-items:center;flex-wrap:wrap;gap:12px">
                    @include('layouts.partials.header-extras')
                </div>
            @endauth
        </nav>
    </header>
    <main class="app-main-top">
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @if (session('warning'))
            <div class="flash-warning">{{ session('warning') }}</div>
        @endif
        @if ($errors->any())
            <div class="card" style="border-color:#b91c1c">
                <ul style="margin:0;padding-left:18px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
    @auth
        @if($guiShowAppVersion ?? true)
            <footer class="app-footer-topnav muted">
                {{ __('settings.gui.footer_version_label') }} <strong>{{ $appReleaseInfo->label() }}</strong>
            </footer>
        @endif
    @endauth
@endif

@stack('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
@if (app()->getLocale() === 'id')
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
@endif
<script src="{{ asset('js/flatpickr-init.js') }}"></script>
<script src="{{ asset('js/money-input.js') }}" defer></script>
@if(auth()->check() && ($guiLayout ?? 'topnav') === 'sidebar')
    <script src="{{ asset('js/sidebar-layout.js') }}" defer></script>
@endif
@auth
<div id="delete-confirm-backdrop" class="delete-confirm-backdrop" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="delete-confirm-title" aria-describedby="delete-confirm-message">
    <div class="delete-confirm-dialog" id="delete-confirm-dialog" role="document">
        <h2 id="delete-confirm-title" class="delete-confirm-title">{{ __('forms.common.delete_confirm_title') }}</h2>
        <p id="delete-confirm-message" class="delete-confirm-message">{{ __('forms.common.delete_confirm_message') }}</p>
        <div class="delete-confirm-actions">
            <button type="button" class="btn btn-secondary" id="delete-confirm-no">{{ __('forms.common.delete_confirm_no') }}</button>
            <button type="button" class="btn btn-danger" id="delete-confirm-yes">{{ __('forms.common.delete_confirm_yes') }}</button>
        </div>
    </div>
</div>
<script>
(function () {
    var backdrop = document.getElementById('delete-confirm-backdrop');
    if (!backdrop) {
        return;
    }
    var btnYes = document.getElementById('delete-confirm-yes');
    var btnNo = document.getElementById('delete-confirm-no');
    var dialog = document.getElementById('delete-confirm-dialog');
    var pendingForm = null;
    if (dialog) {
        dialog.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    function openModal(form) {
        pendingForm = form;
        document.body.classList.add('delete-confirm-open');
        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
        if (btnYes) {
            btnYes.focus();
        }
    }

    function closeModal() {
        pendingForm = null;
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('delete-confirm-open');
    }

    function confirmDelete() {
        if (!pendingForm) {
            closeModal();
            return;
        }
        var form = pendingForm;
        pendingForm = null;
        closeModal();
        form.setAttribute('data-delete-confirmed', '1');
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (form.nodeName !== 'FORM' || !form.classList.contains('form-delete-confirm')) {
            return;
        }
        if (form.getAttribute('data-delete-confirmed') === '1') {
            form.removeAttribute('data-delete-confirmed');
            return;
        }
        e.preventDefault();
        e.stopImmediatePropagation();
        openModal(form);
    }, true);

    if (btnYes) {
        btnYes.addEventListener('click', confirmDelete);
    }
    if (btnNo) {
        btnNo.addEventListener('click', closeModal);
    }
    backdrop.addEventListener('click', closeModal);
    document.addEventListener('keydown', function (ev) {
        if (ev.key !== 'Escape' || !backdrop.classList.contains('is-open')) {
            return;
        }
        closeModal();
    });
})();
</script>
@endauth
</body>
</html>
