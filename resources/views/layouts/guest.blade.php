<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.login') }} — {{ __('messages.app_title') }}</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #0f172a; color: #e2e8f0; display: flex; min-height: 100vh; align-items: center; justify-content: center; padding: 24px 12px; box-sizing: border-box; }
        .guest-shell { width: min(420px, 100%); }
        .guest-brand { text-align: center; margin-bottom: 20px; }
        .guest-brand img { max-height: 56px; max-width: min(280px, 100%); width: auto; height: auto; object-fit: contain; display: inline-block; }
        .guest-brand-fallback { font-size: 1.25rem; font-weight: 700; color: #e2e8f0; line-height: 1.3; word-break: break-word; }
        .card { background: #1e293b; border: 1px solid #334155; border-radius: 12px; padding: 24px; box-sizing: border-box; }
        label { display: block; margin-top: 10px; font-size: 12px; color: #94a3b8; }
        input[type="email"], input[type="password"], input[type="text"] { width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid #334155; background: #0b1220; color: #e2e8f0; box-sizing: border-box; }
        .password-wrap { position: relative; margin-top: 0; }
        .password-wrap input { padding-right: 46px; }
        .password-toggle {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            background: transparent; border: none; cursor: pointer; padding: 6px; margin: 0;
            color: #94a3b8; border-radius: 6px; display: flex; align-items: center; justify-content: center;
            width: auto; line-height: 0;
        }
        .password-toggle:hover { color: #e2e8f0; background: rgba(148, 163, 184, 0.12); }
        .password-toggle:focus-visible { outline: 2px solid #0ea5e9; outline-offset: 2px; }
        .password-toggle svg { width: 20px; height: 20px; display: block; }
        .password-toggle .icon-hide { display: none; }
        .password-toggle.is-visible .icon-show { display: none; }
        .password-toggle.is-visible .icon-hide { display: block; }
        button[type="submit"] { margin-top: 14px; width: 100%; padding: 10px; border-radius: 8px; border: none; background: #0ea5e9; color: #fff; font-weight: 600; cursor: pointer; }
        form[method="post"] select { margin-top: 8px; width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #334155; background: #0b1220; color: #e2e8f0; box-sizing: border-box; }
    </style>
</head>
<body>
<div class="guest-shell">
    <div class="guest-brand">
        @if (filled($systemLogoUrl ?? null))
            <img src="{{ $systemLogoUrl }}" alt="">
        @else
            <div class="guest-brand-fallback">{{ config('app.name') }}</div>
        @endif
    </div>
    <div class="card">
        <h1 style="margin-top:0;font-size:18px">{{ __('messages.login') }}</h1>
        <form method="post" action="{{ route('locale.update') }}" style="margin-bottom:12px">
            @csrf
            <label for="locale">{{ __('messages.language') }}</label>
            <select id="locale" name="locale" onchange="this.form.submit()">
                <option value="id" @selected(app()->getLocale() === 'id')>Indonesia</option>
                <option value="en" @selected(app()->getLocale() === 'en')>English</option>
            </select>
        </form>
        @yield('content')
    </div>
</div>
@stack('scripts')
</body>
</html>
