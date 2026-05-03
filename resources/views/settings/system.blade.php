@extends('layouts.app')

@section('title', __('settings.tabs.system'))

@push('styles')
<style>
    .settings-system h2 { margin: 0 0 12px; font-size: 15px; font-weight: 600; color: #94a3b8; }
    .settings-system .section-card { margin-bottom: 16px; }
    .settings-system .changelog-box {
        max-height: 320px; overflow: auto; white-space: pre-wrap; word-break: break-word;
        font-size: 13px; line-height: 1.45; background: #0b1220; padding: 12px; border-radius: 8px;
        border: 1px solid #334155; margin: 0;
    }
    body.gui-theme-light .settings-system .changelog-box { background: #f1f5f9; border-color: #e2e8f0; color: #0f172a; }
    .settings-system .logo-preview-wrap { display: flex; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-top: 8px; }
    .settings-system .logo-preview-wrap img { max-height: 56px; width: auto; border-radius: 8px; border: 1px solid #334155; padding: 6px; background: #0b1220; }
    body.gui-theme-light .settings-system .logo-preview-wrap img { background: #fff; border-color: #e2e8f0; }
    .settings-system .release-line { font-size: 15px; margin: 0 0 4px; }
    .settings-system .release-meta { font-size: 13px; color: #94a3b8; margin: 0; }
    .system-layout {
        display: grid;
        gap: 16px;
        align-items: start;
    }
    @media (min-width: 1100px) {
        .system-layout {
            grid-template-columns: minmax(0, 1fr) minmax(280px, 380px);
        }
        .system-layout-aside {
            position: sticky;
            top: 16px;
            max-height: calc(100vh - 32px);
            display: flex;
            flex-direction: column;
            margin-bottom: 0 !important;
        }
        .activity-scroll {
            overflow: auto;
            flex: 1;
            min-height: 120px;
            margin-top: 4px;
            margin-bottom: -4px;
        }
    }
    .activity-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .activity-table th, .activity-table td {
        border-bottom: 1px solid #334155;
        padding: 8px 6px;
        text-align: left;
        vertical-align: top;
    }
    .activity-table th { color: #94a3b8; font-weight: 600; font-size: 11px; text-transform: uppercase; letter-spacing: 0.02em; }
    .activity-table td { word-break: break-word; }
    .activity-table .col-ip { display: none; }
    @media (min-width: 1100px) {
        .activity-table .col-ip { display: table-cell; }
    }
    body.gui-theme-light .activity-table th, body.gui-theme-light .activity-table td { border-color: #e2e8f0; }
</style>
@endpush

@section('content')
    @include('settings._tabs')
    <div class="settings-system">
        <h1>{{ __('settings.system.title') }}</h1>

        <div class="system-layout">
            <div class="system-layout-main">
                <div class="card section-card">
                    <h2>{{ __('settings.system.section_release') }}</h2>
                    <p class="release-line"><strong>{{ $appReleaseInfo->version() }}</strong>@if($appReleaseInfo->build())<span class="muted"> · build {{ $appReleaseInfo->build() }}</span>@endif</p>
                    <p class="release-meta">{{ __('settings.system.release_help') }}</p>
                </div>

                <div class="card section-card">
                    <form method="post" action="{{ route('settings.system.update') }}" enctype="multipart/form-data">
                        @csrf

                        <h2>{{ __('settings.system.section_identity') }}</h2>
                        <label for="app_name">{{ __('settings.system.app_name') }}</label>
                        <input id="app_name" name="app_name" type="text" value="{{ old('app_name', $appName) }}" required>

                        <label for="app_timezone">{{ __('settings.system.timezone') }}</label>
                        <input id="app_timezone" name="app_timezone" type="text" value="{{ old('app_timezone', $timezone) }}" required>

                        <label class="form-checkbox-label" style="margin-top:12px">
                            <input type="checkbox" name="app_debug" value="1" class="form-checkbox-input" @checked(old('app_debug', $debug))>
                            <span class="form-checkbox-text">{{ __('settings.system.debug') }}</span>
                        </label>
                        <p class="muted">{{ __('settings.system.debug_help') }}</p>

                        <h2 style="margin-top:20px">{{ __('settings.system.section_branding') }}</h2>
                        <label for="logo">{{ __('settings.system.logo') }}</label>
                        <input id="logo" name="logo" type="file" accept="image/*">
                        <p class="muted">{{ __('settings.system.logo_help') }}</p>
                        @if ($logoPath)
                            <div class="logo-preview-wrap">
                                <div>
                                    <img src="{{ public_storage_url($logoPath) }}" alt="">
                                </div>
                                <label class="form-checkbox-label" style="margin:0">
                                    <input type="checkbox" name="remove_logo" value="1" class="form-checkbox-input" @checked(old('remove_logo'))>
                                    <span class="form-checkbox-text">{{ __('settings.system.remove_logo') }}</span>
                                </label>
                            </div>
                        @endif

                        <h2 style="margin-top:20px">{{ __('settings.system.section_contact') }}</h2>
                        <label for="contact_phone">{{ __('settings.system.contact_phone') }}</label>
                        <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone', $contactPhone) }}" autocomplete="tel">

                        <label for="contact_email">{{ __('settings.system.contact_email') }}</label>
                        <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $contactEmail) }}" autocomplete="email">

                        <h2 style="margin-top:20px">{{ __('settings.system.section_credits') }}</h2>
                        <label for="credits">{{ __('settings.system.credits') }}</label>
                        <textarea id="credits" name="credits" rows="6" placeholder="{{ __('settings.system.credits_placeholder') }}">{{ old('credits', $credits) }}</textarea>
                        <p class="muted">{{ __('settings.system.credits_help') }}</p>

                        <div style="margin-top:16px" class="row-actions">
                            <button type="submit">{{ __('settings.system.save') }}</button>
                        </div>
                    </form>
                </div>

                @if ($changelogText !== null)
                    <div class="card section-card">
                        <h2>{{ __('settings.system.section_changelog') }}</h2>
                        <p class="muted" style="margin-top:0">{{ __('settings.system.changelog_source', ['file' => $changelogFilename]) }}</p>
                        <pre class="changelog-box" aria-label="{{ __('settings.system.section_changelog') }}">{{ $changelogText }}</pre>
                    </div>
                @else
                    <div class="card section-card">
                        <h2>{{ __('settings.system.section_changelog') }}</h2>
                        <p class="muted">{{ __('settings.system.changelog_missing') }}</p>
                    </div>
                @endif

                <div class="card">
                    <form method="post" action="{{ route('settings.config.clear') }}">
                        @csrf
                        <button type="submit" class="btn-secondary">{{ __('settings.system.clear_config') }}</button>
                    </form>
                </div>
            </div>

            <aside class="card section-card system-layout-aside">
                <h2 style="margin-bottom:4px">{{ __('settings.system.section_activity') }}</h2>
                <p class="muted" style="margin:0 0 8px;font-size:12px">{{ __('settings.system.activity_hint') }}</p>
                @if ($activityLogs->isEmpty())
                    <p class="muted" style="margin:0">{{ __('settings.system.activity_empty') }}</p>
                @else
                    <div class="activity-scroll">
                        <table class="activity-table">
                            <thead>
                                <tr>
                                    <th>{{ __('settings.system.activity_col_time') }}</th>
                                    <th>{{ __('settings.system.activity_col_user') }}</th>
                                    <th>{{ __('settings.system.activity_col_event') }}</th>
                                    <th class="col-ip">{{ __('settings.system.activity_col_ip') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($activityLogs as $log)
                                    <tr>
                                        <td style="white-space:nowrap">{{ $log->created_at?->timezone(config('app.timezone'))->format('d M Y H:i') }}</td>
                                        <td>
                                            @if ($log->user)
                                                <span style="display:block">{{ $log->user->name }}</span>
                                                <span class="muted" style="font-size:11px">{{ $log->user->email }}</span>
                                            @else
                                                <span class="muted">—</span>
                                            @endif
                                        </td>
                                        <td>{{ $log->description }}</td>
                                        <td class="col-ip muted" style="font-size:11px;white-space:nowrap">{{ $log->ip_address ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
