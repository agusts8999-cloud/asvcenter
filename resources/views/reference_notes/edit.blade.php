@extends('layouts.app')

@section('title', __('messages.edit'))

@section('content')
    <h1>{{ __('messages.edit') }} — {{ __('references.title') }}</h1>

    <form method="post" action="{{ route('reference-notes.update', $referenceNote) }}" class="card">
        @csrf
        @method('PUT')

        <label for="title">{{ __('references.field_title') }}</label>
        <input id="title" name="title" type="text" value="{{ old('title', $referenceNote->title) }}" required maxlength="255">

        <label for="body">{{ __('references.field_body') }}</label>
        <textarea id="body" name="body" rows="12" style="max-width:100%;width:100%" required>{{ old('body', $referenceNote->body) }}</textarea>

        <label for="source">{{ __('references.field_source') }}</label>
        <textarea id="source" name="source" rows="4" style="max-width:100%;width:100%">{{ old('source', $referenceNote->source) }}</textarea>

        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('reference-notes.show', $referenceNote) }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
