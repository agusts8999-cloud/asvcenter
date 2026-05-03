<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: system-ui, sans-serif; font-size: 14px; color: #111827; line-height: 1.5;">
<p>{{ __('references.field_title') }}: <strong>{{ $note->title }}</strong></p>
@if (filled($userMessage))
    <p style="white-space: pre-wrap;">{{ $userMessage }}</p>
@else
    <p>{{ __('references.email_attachment_intro') }}</p>
@endif
<hr style="border: none; border-top: 1px solid #e5e7eb; margin: 16px 0;">
<p style="font-size: 12px; color: #6b7280;">{{ config('app.name') }}</p>
</body>
</html>
