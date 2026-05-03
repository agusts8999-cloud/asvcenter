<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ $note->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; line-height: 1.45; }
        h1 { font-size: 17px; margin: 0 0 10px; font-weight: 700; }
        .meta { font-size: 10px; color: #4b5563; margin-bottom: 14px; }
        .section { margin-top: 12px; }
        .label { font-weight: 700; font-size: 11px; margin-bottom: 4px; color: #374151; }
        .body { white-space: pre-wrap; word-break: break-word; }
    </style>
</head>
<body>
<h1>{{ $note->title }}</h1>
<div class="meta">
    {{ __('references.pdf_created_at') }}: {{ $note->created_at?->format('Y-m-d H:i') ?? '—' }}
    @if ($note->author)
        — {{ __('references.pdf_author') }}: {{ $note->author->name }}
    @endif
</div>
<div class="section">
    <div class="label">{{ __('references.field_body') }}</div>
    <div class="body">{{ $note->body }}</div>
</div>
@if (filled($note->source))
    <div class="section">
        <div class="label">{{ __('references.field_source') }}</div>
        <div class="body">{{ $note->source }}</div>
    </div>
@endif
</body>
</html>
