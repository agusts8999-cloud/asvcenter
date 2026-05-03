@extends('layouts.app')

@section('title', $referenceNote->title ?? __('references.title'))

@section('content')
    <div class="row-actions" style="justify-content:space-between">
        <div>
            <h1 style="margin:0">{{ $referenceNote->title }}</h1>
            <p class="muted" style="margin:6px 0 0;font-size:13px">
                {{ __('references.column_created') }}: {{ $referenceNote->created_at?->format('Y-m-d H:i') ?? '—' }}
                @if ($referenceNote->author)
                    — {{ __('references.column_author') }}: {{ $referenceNote->author->name }}
                @endif
            </p>
        </div>
        <div class="row-actions">
            <a class="btn btn-secondary" href="{{ route('reference-notes.index') }}">{{ __('messages.back') }}</a>
            @can('downloadPdf', $referenceNote)
                <a class="btn" href="{{ route('reference-notes.pdf', $referenceNote) }}">{{ __('references.pdf') }}</a>
            @endcan
            @can('update', $referenceNote)
                <a class="btn btn-secondary" href="{{ route('reference-notes.edit', $referenceNote) }}">{{ __('messages.edit') }}</a>
            @endcan
            @can('delete', $referenceNote)
                <form method="post" action="{{ route('reference-notes.destroy', $referenceNote) }}" class="form-delete-confirm" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">{{ __('messages.delete') }}</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="card">
        <p class="muted">{{ __('references.field_body') }}</p>
        <div style="white-space:pre-wrap;word-break:break-word">{{ $referenceNote->body }}</div>
        @if (filled($referenceNote->source))
            <p class="muted" style="margin-top:16px">{{ __('references.field_source') }}</p>
            <div style="white-space:pre-wrap;word-break:break-word">{{ $referenceNote->source }}</div>
        @endif
    </div>

    @can('sendMail', $referenceNote)
        <div class="card">
            <h2 style="margin-top:0;font-size:18px">{{ __('references.email_heading') }}</h2>
            <form method="post" action="{{ route('reference-notes.email', $referenceNote) }}" style="max-width:520px">
                @csrf
                <label for="email">{{ __('references.email_to') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com">

                <label for="message">{{ __('references.email_message') }}</label>
                <textarea id="message" name="message" rows="4" placeholder="{{ __('references.email_attachment_intro') }}">{{ old('message') }}</textarea>

                <div style="margin-top:12px">
                    <button class="btn" type="submit">{{ __('references.email_send') }}</button>
                </div>
            </form>
        </div>
    @endcan
@endsection
