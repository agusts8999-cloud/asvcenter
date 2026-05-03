@extends('layouts.app')

@section('title', __('settings.tabs.locale'))

@section('content')
    @include('settings._tabs')
    <h1>{{ __('settings.locale.title') }}</h1>

    <div class="card">
        <form method="post" action="{{ route('settings.locale.update') }}">
            @csrf
            <label for="default_locale">{{ __('settings.locale.default') }}</label>
            <select id="default_locale" name="default_locale" required>
                @foreach (config('app.available_locales', ['id', 'en']) as $loc)
                    <option value="{{ $loc }}" @selected(old('default_locale', $defaultLocale) === $loc)>{{ strtoupper($loc) }}</option>
                @endforeach
            </select>

            <div style="margin-top:12px">
                <button type="submit">{{ __('settings.locale.save') }}</button>
            </div>
        </form>
    </div>
@endsection
