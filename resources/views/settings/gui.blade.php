@extends('layouts.app')

@section('title', __('settings.tabs.gui'))

@section('content')
    @include('settings._tabs')
    <h1>{{ __('settings.gui.title') }}</h1>

    <div class="card">
        <form method="post" action="{{ route('settings.gui.update') }}">
            @csrf

            <h2 style="margin-top:0;font-size:16px">{{ __('settings.gui.section_layout') }}</h2>
            <p class="muted" style="margin:4px 0 12px;font-size:13px">{{ __('settings.gui.layout_help') }}</p>

            <label for="layout">{{ __('settings.gui.layout_template') }}</label>
            <select id="layout" name="layout" required>
                <option value="topnav" @selected(old('layout', $layout) === 'topnav')>{{ __('settings.gui.layout_topnav') }}</option>
                <option value="sidebar" @selected(old('layout', $layout) === 'sidebar')>{{ __('settings.gui.layout_sidebar') }}</option>
            </select>

            <h2 style="margin-top:20px;font-size:16px">{{ __('settings.gui.section_theme') }}</h2>

            <label for="theme">{{ __('settings.gui.theme') }}</label>
            <select id="theme" name="theme" required>
                <option value="dark" @selected(old('theme', $theme) === 'dark')>{{ __('settings.gui.theme_dark') }}</option>
                <option value="light" @selected(old('theme', $theme) === 'light')>{{ __('settings.gui.theme_light') }}</option>
            </select>

            <label for="density">{{ __('settings.gui.density') }}</label>
            <select id="density" name="density" required>
                <option value="comfortable" @selected(old('density', $density) === 'comfortable')>{{ __('settings.gui.density_comfortable') }}</option>
                <option value="compact" @selected(old('density', $density) === 'compact')>{{ __('settings.gui.density_compact') }}</option>
            </select>

            <h2 style="margin-top:20px;font-size:16px">{{ __('settings.gui.section_chrome') }}</h2>
            <p class="muted" style="margin:4px 0 12px;font-size:13px">{{ __('settings.gui.chrome_help') }}</p>

            <div style="display:flex;flex-direction:column;gap:12px;margin-top:8px">
                <label style="display:flex;align-items:flex-start;gap:10px;margin:0;cursor:pointer;font-size:14px;color:inherit">
                    <input type="checkbox" name="show_menu" value="1" @checked(old('show_menu', $showMenu)) style="width:auto;max-width:none;margin-top:4px">
                    <span>{{ __('settings.gui.opt_menu') }}</span>
                </label>
                <label style="display:flex;align-items:flex-start;gap:10px;margin:0;cursor:pointer;font-size:14px;color:inherit">
                    <input type="checkbox" name="show_app_title" value="1" @checked(old('show_app_title', $showAppTitle)) style="width:auto;max-width:none;margin-top:4px">
                    <span>{{ __('settings.gui.opt_app_title') }}</span>
                </label>
                <label style="display:flex;align-items:flex-start;gap:10px;margin:0;cursor:pointer;font-size:14px;color:inherit">
                    <input type="checkbox" name="show_profile" value="1" @checked(old('show_profile', $showProfile)) style="width:auto;max-width:none;margin-top:4px">
                    <span>{{ __('settings.gui.opt_profile') }}</span>
                </label>
                <label style="display:flex;align-items:flex-start;gap:10px;margin:0;cursor:pointer;font-size:14px;color:inherit">
                    <input type="checkbox" name="show_notifications" value="1" @checked(old('show_notifications', $showNotifications)) style="width:auto;max-width:none;margin-top:4px">
                    <span>{{ __('settings.gui.opt_notifications') }}</span>
                </label>
                <label style="display:flex;align-items:flex-start;gap:10px;margin:0;cursor:pointer;font-size:14px;color:inherit">
                    <input type="checkbox" name="show_app_version" value="1" @checked(old('show_app_version', $showAppVersion)) style="width:auto;max-width:none;margin-top:4px">
                    <span>{{ __('settings.gui.opt_app_version') }}</span>
                </label>
            </div>

            <div style="margin-top:16px">
                <button type="submit" class="btn">{{ __('settings.gui.save') }}</button>
            </div>
        </form>
    </div>
@endsection
