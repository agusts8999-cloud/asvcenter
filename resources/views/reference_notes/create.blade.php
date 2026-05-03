@extends('layouts.app')

@section('title', __('messages.create'))

@section('content')
    <h1>{{ __('messages.create') }} — {{ __('references.title') }}</h1>

    <form method="post" action="{{ route('reference-notes.store') }}" class="card">
        @csrf
        <p class="muted" style="margin:0 0 12px;font-size:13px">{{ __('references.title_help_create') }}</p>

        <label for="body">{{ __('references.field_body') }}</label>
        <textarea id="body" name="body" rows="12" style="max-width:100%;width:100%" required>{{ old('body') }}</textarea>

        <label for="source">{{ __('references.field_source') }}</label>
        <textarea id="source" name="source" rows="4" style="max-width:100%;width:100%">{{ old('source') }}</textarea>

        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('reference-notes.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
