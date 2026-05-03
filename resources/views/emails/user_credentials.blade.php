<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('forms.users.credentials_email_subject') }}</title>
</head>
<body style="font-family:system-ui,sans-serif;line-height:1.5;color:#0f172a;background:#f8fafc;padding:24px;">
    <div style="max-width:520px;margin:0 auto;background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:24px;">
        <p style="margin:0 0 12px;">{{ __('forms.users.credentials_email_greeting', ['name' => $user->name]) }}</p>
        <p style="margin:0 0 12px;">{{ __('forms.users.credentials_email_intro') }}</p>
        <table style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;">
            <tr>
                <td style="padding:8px 0;border-bottom:1px solid #e2e8f0;color:#64748b;">{{ __('forms.fields.email') }}</td>
                <td style="padding:8px 0;border-bottom:1px solid #e2e8f0;"><strong>{{ $user->email }}</strong></td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#64748b;">{{ __('forms.fields.password') }}</td>
                <td style="padding:8px 0;"><strong style="word-break:break-all;">{{ $plainPassword }}</strong></td>
            </tr>
        </table>
        <p style="margin:16px 0 12px;">
            <a href="{{ $loginUrl }}" style="display:inline-block;background:#0ea5e9;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px;font-weight:600;">{{ __('forms.users.credentials_email_login_button') }}</a>
        </p>
        <p style="margin:16px 0 0;font-size:13px;color:#64748b;">{{ __('forms.users.credentials_email_security_note') }}</p>
    </div>
</body>
</html>
