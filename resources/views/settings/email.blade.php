@extends('layouts.app')

@section('title', __('settings.email.title'))

@section('content')
    @include('settings._tabs')
    <h1>{{ __('settings.email.title') }}</h1>

    <div class="card">
        <p class="muted" style="margin:0 0 16px;font-size:13px">{{ __('settings.email.intro') }}</p>
        <form method="post" action="{{ route('settings.email.update') }}">
            @csrf
            <h2 style="margin:0 0 8px;font-size:16px">{{ __('settings.email.section_smtp') }}</h2>
            <p class="muted" style="margin:0 0 12px;font-size:13px">{{ __('settings.email.section_smtp_help') }}</p>

            <label for="smtp_host">{{ __('settings.email.smtp_host') }}</label>
            <input id="smtp_host" name="smtp_host" type="text" value="{{ old('smtp_host', $smtpHost) }}" maxlength="255" autocomplete="off" placeholder="smtp.example.com">

            <label for="smtp_port">{{ __('settings.email.smtp_port') }}</label>
            <input id="smtp_port" name="smtp_port" type="number" value="{{ old('smtp_port', $smtpPort) }}" min="1" max="65535" style="max-width:120px">

            <label for="smtp_encryption">{{ __('settings.email.smtp_encryption') }}</label>
            <select id="smtp_encryption" name="smtp_encryption">
                @foreach (['tls' => __('settings.email.enc_tls'), 'ssl' => __('settings.email.enc_ssl'), 'none' => __('settings.email.enc_none')] as $val => $label)
                    <option value="{{ $val }}" @selected(old('smtp_encryption', $smtpEncryption) === $val)>{{ $label }}</option>
                @endforeach
            </select>

            <label for="smtp_username">{{ __('settings.email.smtp_username') }}</label>
            <input id="smtp_username" name="smtp_username" type="text" value="{{ old('smtp_username', $smtpUsername) }}" maxlength="255" autocomplete="username">

            <label for="smtp_password">{{ __('settings.email.smtp_password') }}</label>
            <input id="smtp_password" name="smtp_password" type="password" autocomplete="new-password" placeholder="{{ __('settings.email.smtp_password_placeholder') }}">
            @if ($hasSmtpPassword)
                <p class="muted" style="margin:4px 0 0;font-size:12px">{{ __('settings.email.smtp_password_unchanged') }}</p>
            @endif

            <label for="mail_from_address">{{ __('settings.email.mail_from_address') }}</label>
            <input id="mail_from_address" name="mail_from_address" type="email" value="{{ old('mail_from_address', $mailFromAddress) }}" maxlength="255" placeholder="billing@example.com">

            <label for="mail_from_name">{{ __('settings.email.mail_from_name') }}</label>
            <input id="mail_from_name" name="mail_from_name" type="text" value="{{ old('mail_from_name', $mailFromName) }}" maxlength="255" placeholder="{{ config('app.name') }}">

            <div style="margin-top:16px">
                <button class="btn" type="submit">{{ __('settings.email.save') }}</button>
            </div>
        </form>
    </div>
@endsection
